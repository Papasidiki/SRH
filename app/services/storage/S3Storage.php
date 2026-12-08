<?php
/**
 * Stockage cloud compatible S3 : Amazon S3, Cloudflare R2, Backblaze B2,
 * Wasabi, DigitalOcean Spaces, MinIO...
 *
 * Configuration dans .env :
 *   STORAGE_DRIVER=s3
 *   S3_ENDPOINT=https://<compte>.r2.cloudflarestorage.com   (ou https://s3.eu-west-3.amazonaws.com)
 *   S3_REGION=auto                                          (ou eu-west-3...)
 *   S3_BUCKET=nom-du-bucket   (bucket PRIVÉ)
 *   S3_ACCESS_KEY=...
 *   S3_SECRET_KEY=...
 *
 * Aucune bibliothèque externe : les requêtes sont signées (AWS Signature V4)
 * et envoyées avec les fonctions HTTP de PHP. L'extension openssl est requise
 * (toujours disponible chez les hébergeurs).
 *
 * Les téléchargements ne passent pas par le serveur : l'étudiant est redirigé
 * vers une adresse signée valable 5 minutes. Le bucket reste privé.
 */
class S3Storage implements StorageInterface
{
    private string $endpoint;
    private string $region;
    private string $bucket;
    private string $cleAcces;
    private string $cleSecrete;

    public function __construct(array $config)
    {
        foreach (['endpoint', 'region', 'bucket', 'access_key', 'secret_key'] as $champ) {
            if (empty($config[$champ])) {
                throw new RuntimeException("Configuration S3 incomplète : S3_" . strtoupper($champ) . " est vide dans .env");
            }
        }
        $this->endpoint   = rtrim($config['endpoint'], '/');
        $this->region     = $config['region'];
        $this->bucket     = $config['bucket'];
        $this->cleAcces   = $config['access_key'];
        $this->cleSecrete = $config['secret_key'];
    }

    public function nom(): string
    {
        return 's3';
    }

    public function enregistrer(string $cheminSource, string $cle, string $mime): void
    {
        $code = $this->requete('PUT', $cle, (string) file_get_contents($cheminSource), ['content-type' => $mime]);
        if ($code !== 200) {
            throw new RuntimeException("Le stockage cloud a refusé le fichier (code HTTP {$code}).");
        }
    }

    public function supprimer(string $cle): void
    {
        $this->requete('DELETE', $cle);
    }

    public function existe(string $cle): bool
    {
        return $this->requete('HEAD', $cle) === 200;
    }

    public function envoyer(string $cle, string $mime, string $nomFichier, bool $enLigne): never
    {
        $this->verifierCle($cle);
        [$date, $jour, $portee] = $this->horodatage();

        $parametres = [
            'X-Amz-Algorithm'              => 'AWS4-HMAC-SHA256',
            'X-Amz-Credential'             => $this->cleAcces . '/' . $portee,
            'X-Amz-Date'                   => $date,
            'X-Amz-Expires'                => '300',
            'X-Amz-SignedHeaders'          => 'host',
            'response-content-disposition' => StorageFactory::disposition($nomFichier, $enLigne),
            'response-content-type'        => $mime,
        ];
        ksort($parametres, SORT_STRING);
        $requeteUrl = implode('&', array_map(
            fn ($cle, $valeur) => rawurlencode($cle) . '=' . rawurlencode($valeur),
            array_keys($parametres),
            $parametres
        ));

        $canonique = "GET\n" . $this->cheminCanonique($cle) . "\n" . $requeteUrl . "\n"
                   . 'host:' . $this->hote() . "\n\nhost\nUNSIGNED-PAYLOAD";
        $signature = $this->signer($canonique, $date, $jour, $portee);

        header('Location: ' . $this->endpoint . $this->cheminCanonique($cle) . '?' . $requeteUrl
            . '&X-Amz-Signature=' . $signature);
        exit;
    }

    // ------------------------------------------------------------------
    // Signature AWS V4
    // ------------------------------------------------------------------

    private function requete(string $methode, string $cle, string $contenu = '', array $entetesSupp = []): int
    {
        $this->verifierCle($cle);
        [$date, $jour, $portee] = $this->horodatage();
        $hashContenu = hash('sha256', $contenu);

        $entetes = array_change_key_case($entetesSupp, CASE_LOWER) + [
            'host'                 => $this->hote(),
            'x-amz-content-sha256' => $hashContenu,
            'x-amz-date'           => $date,
        ];
        ksort($entetes, SORT_STRING);

        $canoniques = '';
        foreach ($entetes as $nom => $valeur) {
            $canoniques .= $nom . ':' . trim($valeur) . "\n";
        }
        $signes = implode(';', array_keys($entetes));

        $canonique = $methode . "\n" . $this->cheminCanonique($cle) . "\n\n"
                   . $canoniques . "\n" . $signes . "\n" . $hashContenu;
        $signature = $this->signer($canonique, $date, $jour, $portee);

        $lignes = [];
        foreach ($entetes as $nom => $valeur) {
            if ($nom !== 'host') {
                $lignes[] = $nom . ': ' . $valeur;
            }
        }
        $lignes[] = 'Authorization: AWS4-HMAC-SHA256 Credential=' . $this->cleAcces . '/' . $portee
                  . ', SignedHeaders=' . $signes . ', Signature=' . $signature;

        $contexte = stream_context_create(['http' => [
            'method'        => $methode,
            'header'        => implode("\r\n", $lignes),
            'content'       => $contenu,
            'ignore_errors' => true,
            'timeout'       => 120,
        ]]);

        $http_response_header = [];
        $reponse = @file_get_contents($this->endpoint . $this->cheminCanonique($cle), false, $contexte);

        if ($reponse === false && empty($http_response_header)) {
            throw new RuntimeException('Connexion au stockage cloud impossible (vérifiez S3_ENDPOINT et l\'extension openssl).');
        }

        preg_match('#^HTTP/\S+\s+(\d{3})#', $http_response_header[0] ?? '', $m);
        return (int) ($m[1] ?? 0);
    }

    private function signer(string $requeteCanonique, string $date, string $jour, string $portee): string
    {
        $aSigner = "AWS4-HMAC-SHA256\n{$date}\n{$portee}\n" . hash('sha256', $requeteCanonique);

        $cle = hash_hmac('sha256', $jour, 'AWS4' . $this->cleSecrete, true);
        $cle = hash_hmac('sha256', $this->region, $cle, true);
        $cle = hash_hmac('sha256', 's3', $cle, true);
        $cle = hash_hmac('sha256', 'aws4_request', $cle, true);

        return hash_hmac('sha256', $aSigner, $cle);
    }

    private function horodatage(): array
    {
        $date = gmdate('Ymd\THis\Z');
        $jour = substr($date, 0, 8);
        return [$date, $jour, "{$jour}/{$this->region}/s3/aws4_request"];
    }

    private function hote(): string
    {
        $hote = (string) parse_url($this->endpoint, PHP_URL_HOST);
        $port = parse_url($this->endpoint, PHP_URL_PORT);
        return $port ? "{$hote}:{$port}" : $hote;
    }

    /** /bucket/2026/11/abc... (adressage "path-style", compatible avec tous les fournisseurs). */
    private function cheminCanonique(string $cle): string
    {
        $segments = array_map('rawurlencode', explode('/', $cle));
        return '/' . rawurlencode($this->bucket) . '/' . implode('/', $segments);
    }

    private function verifierCle(string $cle): void
    {
        if (!StorageFactory::cleValide($cle)) {
            throw new RuntimeException('Clé de stockage invalide.');
        }
    }
}
