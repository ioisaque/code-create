<?php

use chillerlan\QRCode\{QRCode, QROptions};
use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Data\QRMatrix;
use chillerlan\QRCode\Output\{QRGdImagePNG, QRCodeOutputException};

require_once __DIR__ . '/vendor/autoload.php';

/*
 * Class definition
 */

class QRImageWithLogo extends QRGdImagePNG
{

    /**
     * @param string|null $file
     * @param string|null $logo
     *
     * @return string
     * @throws \chillerlan\QRCode\Output\QRCodeOutputException
     */
    public function dump(string $file = null, string $logo = null): string
    {
        // set returnResource to true to skip further processing for now
        $this->options->returnResource = true;

        // of course, you could accept other formats too (such as resource or Imagick)
        // I'm not checking for the file type either for simplicity reasons (assuming PNG)
        if (!is_file($logo) || !is_readable($logo)) {
            throw new QRCodeOutputException('invalid logo');
        }

        // there's no need to save the result of dump() into $this->image here
        parent::dump($file);

        $im = imagecreatefrompng($logo);

        // get logo image size
        $w = imagesx($im);
        $h = imagesy($im);

        // set new logo size, leave a border of 1 module (no proportional resize/centering)
        $lw = (($this->options->logoSpaceWidth - 2) * $this->options->scale);
        $lh = (($this->options->logoSpaceHeight - 2) * $this->options->scale);

        // get the qrcode size
        $ql = ($this->matrix->getSize() * $this->options->scale);

        // scale the logo and copy it over. done!
        imagecopyresampled($this->image, $im, (($ql - $lw) / 2), (($ql - $lh) / 2), 0, 0, $lw, $lh, $w, $h);

        $imageData = $this->dumpImage();

        $this->saveToFile($imageData, $file);

        if ($this->options->outputBase64) {
            $imageData = $this->toBase64DataURI($imageData);
        }

        return $imageData;
    }
}


/*
* Runtime
*/
if (isset($_GET["txt"])) :
    $QR_CONTENT = urldecode($_GET["txt"]);

    $options = new QROptions;

        $options->scale               = 10;
    $options->outputBase64        = false;
    $options->drawLightModules    = false;
    $options->imageTransparent    = false;
    $options->drawCircularModules = isset($_GET["redondo"]);
    // $options->keepAsSquare        = [
    //     QRMatrix::M_FINDER,
    //     QRMatrix::M_FINDER_DOT,
    //     QRMatrix::M_ALIGNMENT_DARK
    // ];
    // ecc level H is required for logo space
    $options->eccLevel            = EccLevel::H;
    $options->addLogoSpace        = true;
    $options->logoSpaceWidth      = 9;
    $options->logoSpaceHeight     = 9;

    if (isset($_GET["asaas"]))
        $options->moduleValues = [
            QRMatrix::M_FINDER_DOT      => [0, 48, 185], // The big 'dots'
            QRMatrix::M_FINDER_DARK     => [0, 48, 185], // The main squares
            QRMatrix::M_ALIGNMENT_DARK  => [0, 0, 0], // The small squares

            QRMatrix::M_DATA_DARK       => [0, 0, 0], // Data part
            QRMatrix::M_VERSION_DARK    => [0, 0, 0], // Data part

            QRMatrix::M_DARKMODULE      => [0, 0, 0], // Data part
            QRMatrix::M_FORMAT_DARK     => [0, 0, 0], // Data part
            QRMatrix::M_TIMING_DARK     => [0, 0, 0], // Data part
        ];

    $qrcode = new QRCode($options);
    $qrcode->addByteSegment($QR_CONTENT);

    $qrOutputInterface = new QRImageWithLogo($options, $qrcode->getQRMatrix());

    // dump the output, with an additional logo
    // the logo could also be supplied via the options, see the svgWithLogo example
    $out = $qrOutputInterface->dump(null, __DIR__ . '/assets/icon.png');


    header('Content-type: image/png');

    echo $out;
    exit;
?>
<?php else : ?>
    <!DOCTYPE html>
    <html lang="pt-br">
    <head>
        <!-- INDEX -->
        <meta name="robots" content="index, follow" />
        <meta name="author" content="Isaque Costa" />
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
        <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1,user-scalable=0,viewport-fit=cover">
        <!-- DESCRIPTION -->
        <title>QRcode - isaque.it</title>
        <meta content="QRcode - isaque.it" property="og:title" />
        <meta content="Gerador gratuito de QRcode." name="description">
        <meta content="Gerador gratuito de QRcode." property="og:description">
        <meta name="keywords" content="gerar, qrcode, gratuito, free, fácil, facil, rápido, rapido, simples, barcode, qr, code, responsivo, vector, minimalista, design, simples, bonito, ideyou, ios, android, isaque costa, isaque.it" />
        <!-- FAVICONS -->
        <link rel="apple-touch-icon" href="https://cdn.isaque.it/assets/icons/apple-icon-180.png">
        <link rel="icon" type="image/png" sizes="64x64" href="https://cdn.isaque.it/assets/icons/favicon-64.png">
        <link rel="icon" type="image/png" sizes="196x196" href="https://cdn.isaque.it/assets/icons/favicon-196.png">
        <meta name="msapplication-square70x70logo" content="https://cdn.isaque.it/assets/icons/mstile-icon-128.png">
        <meta name="msapplication-square150x150logo" content="https://cdn.isaque.it/assets/icons/mstile-icon-270.png">
        <meta name="msapplication-square310x310logo" content="https://cdn.isaque.it/assets/icons/mstile-icon-558.png">
        <meta name="msapplication-wide310x150logo" content="https://cdn.isaque.it/assets/icons/mstile-icon-558-270.png">
        <!-- ASSETS -->
        <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.isaque.it/assets/css/main-styles.css" rel="stylesheet" />
        <link href="https://cdn.isaque.it/assets/css/mobile-styles.css" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,700%7CPoppins:400,500" rel="stylesheet" />
    </head>
    <body style="background-color: #820bcd;">
        <div class="main-area">
            <span>
                <h1>QR</h1>
                <h6>O código é atualizado na hora,<br> clique na imagem para download. ;)</h6>
            </span>
            <a><canvas data-tilt data-tilt-scale="1.2"></canvas></a>
            <input class="form-control text-center mt-5 bg-purple" value="https://isaque.it">
        </div>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/tilt.js/1.2.1/tilt.jquery.min.js"></script>
        <script src="https://cdn.isaque.it/plugins/block-qrcode/gist.js"></script>
        <script src="assets/main.js"></script>
    </body>
    </html>
<?php endif; ?>