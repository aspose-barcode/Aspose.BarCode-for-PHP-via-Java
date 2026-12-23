<?php

namespace Aspose\Barcode\Recognition;

use Aspose\Barcode\Bridge\BarcodeReaderDTO;
use Exception;
use Aspose\Barcode\Internal\BarcodeException;
use Aspose\Barcode\Internal\CommonUtility;
use Aspose\Barcode\Internal\Communicator;
use Aspose\Barcode\Internal\License;
use Aspose\Barcode\Internal\Rectangle;
use Aspose\Barcode\Internal\ThriftConnection;
use InvalidArgumentException;
use RuntimeException;
use TypeError;

/**
 * Recognizes barcodes in an image.
 * @code
 * $reader = new BarCodeReader("test.png", null, [DecodeType::CODE_39, DecodeType::CODE_128]);
 * foreach ($reader->readBarCodes() as $result) {
 *     echo $result->getCodeText(), PHP_EOL;
 * }
 * @endcode
 */
class BarCodeReader implements Communicator
{
    private $barCodeReaderDto;

    private function getBarCodeReaderDto(): BarcodeReaderDTO
    {
        return $this->barCodeReaderDto;
    }

    private function setBarCodeReaderDto(BarcodeReaderDTO $barCodeReaderDto): void
    {
        $this->barCodeReaderDto = $barCodeReaderDto;
    }

    private QualitySettings $qualitySettings;
    private BarcodeSettings $barcodeSettings;
    private $imageResource;
    private $areas;
    private $decodeTypes;

    function __construct($imageResource, $areas, $decodeTypes)
    {
        $this->imageResource = $imageResource;
        $this->areas = $areas;
        $this->decodeTypes = $decodeTypes;
        $this->setBarCodeReaderDto($this->obtainDto()); //TODO redundant ?
        $this->initFieldsFromDto();
    }

    public function obtainDto(...$args): BarcodeReaderDTO
    {
        $thriftConnection = new ThriftConnection();
        $client = $thriftConnection->openConnection();
        $barcodeReaderDTO = $client->BarcodeReader_ctor();
        $thriftConnection->closeConnection();
        return $barcodeReaderDTO;
    }

    public function initFieldsFromDto()
    {
        $this->qualitySettings = new QualitySettings($this->barCodeReaderDto->qualitySettings);
        $this->barcodeSettings = new BarcodeSettings($this->barCodeReaderDto->barcodeSettings);

        if ($this->imageResource !== null)
        {
            $this->initializeImageRelatedFields();
            $this->processDecodeTypes();
        } else
        {
            $this->validateNullState();
        }
    }

    /**
     * Process Image Related Parameters
     */
    private function initializeImageRelatedFields(): void
    {
        $this->barCodeReaderDto->imageData = CommonUtility::convertImageResourceToBinary($this->imageResource);
        $this->barCodeReaderDto->areas = CommonUtility::convertAreasToIntArray($this->areas);
    }

    /**
     * Detect Decode Types
     */
    private function processDecodeTypes(): void
    {
        $decodeTypes = $this->decodeTypes;
        if (is_null($decodeTypes))
        {
            $decodeTypes = [DecodeType::ALL_SUPPORTED_TYPES];
        }
        elseif (is_int($decodeTypes))
        {
            $decodeTypes = [$decodeTypes];
            $this->decodeTypes = $decodeTypes;
        } elseif (!is_array($decodeTypes))
        {
            throw new InvalidArgumentException("Invalid type for decodeTypes. Expected int, array, or null, got " . gettype($decodeTypes));
        }

        if (CommonUtility::isClassContainsConstantValueFromArray(DecodeType::class, $decodeTypes))
        {
            $this->barCodeReaderDto->barCodeReadType = $decodeTypes;
        }
    }

    /**
     * Ensures that when an image is missing, other parameters are also absent.
     *
     * @throws BarcodeException
     */
    private function validateNullState(): void
    {
        if ($this->areas !== null || $this->decodeTypes !== null)
        {
            throw new BarcodeException('Illegal arguments. If $imageResource = null then $areas and $decodeTypes should be null');
        }
    }


    /**
     * Determines whether any of the given decode types is included into
     * @param array $decodeTypes Types to verify.
     * @return bool Value is a true if any types are included into.
     */
    public function containsAny(...$decodeTypes): bool
    {
        try
        {
            foreach ($decodeTypes as $decodeType)
            {
                if (DecodeType::containsAny($decodeType, $this->getBarCodeReaderDto()->barCodeReadType))
                    return true;
            }
            return false;
        }
        catch (Exception $ex)
        {
            throw new BarcodeException($ex->getMessage(), __FILE__, __LINE__);
        }
    }


    protected function init(): void
    {
        $this->qualitySettings = new QualitySettings($this->barCodeReaderDto->qualitySettings);
        $this->barcodeSettings = new BarcodeSettings($this->barCodeReaderDto->qualitySettings);
    }

    /**
     * Recognizes barcodes using the current image and reader settings.
     * @code
     * $reader = new BarCodeReader("test.png", null, DecodeType::QR);
     * foreach ($reader->readBarCodes() as $result) {
     *     echo $result->getCodeText(), PHP_EOL;
     * }
     * @endcode
     * @param $passLicense Whether to pass the configured license with this request.
     * @return BarCodeResult[] Recognized barcodes, or an empty array if none were found.
     * @throws BarcodeException If recognition fails.
     */
    public function readBarCodes(bool $passLicense = false): array
    {
        try
        {
            $thriftConnection = new ThriftConnection();
            $client = $thriftConnection->openConnection();
            // Deciding if the license should be used
            $licenseContent = $passLicense ? License::getLicenseContent() : null;
            // Passing the license or null
            $barcodeReaderDTO = $client->BarcodeReader_readBarCodes($this->barCodeReaderDto, $licenseContent);
            $this->setBarCodeReaderDto($barcodeReaderDTO);
            $thriftConnection->closeConnection();
        }
        catch (Exception $exc)
        {
            CommonUtility::println($exc->getMessage());
            CommonUtility::println("Stack trace: " . $exc->getTraceAsString());
            //TODO BARCODEPHP-919 Make fixes and improvements in exception handling on the Java and PHP sides
            throw CommonUtility::convertBarcodeExceptionDto($exc);
        }
        return $this->getFoundBarCodes();
    }

    /**
     * Gets recognized BarCodeResult array
     *
     * This sample shows how to read barcodes with BarCodeReader
     * @code
     * $reader = new BarCodeReader("test.png", null, [DecodeType::CODE_39, DecodeType::CODE_128]);
     * $reader->readBarCodes();
     * for($i = 0; $reader->getFoundCount() > $i; ++$i)
     * {
     *    print("BarCode CodeText: ". $reader->getFoundBarCodes()[$i]->getCodeText());
     * }
     * @endcode
     * Value: The recognized BarCodeResult array
     */
    function getFoundBarCodes(): array
    {
        // TODO Implement not recognized behavior
        $recognizedResults = array();
        $dtoRef = $this->barCodeReaderDto;
        foreach ($dtoRef->foundBarCodes as $foundBarcode)
        {
            $recognizedResults[] = new BarCodeResult($foundBarcode);
        }

        return $recognizedResults;
    }

    /**
     * Gets the timeout of recognition process in milliseconds.
     *
     * @code
     * $reader = new BarCodeReader("test.png", null, DecodeType::QR);
     * $reader->setTimeout(5000);
     * foreach($reader->readBarCodes() as $result)
     *    print("BarCode CodeText: ".$result->getCodeText());
     * @endcode
     * @return int timeout.
     */
    public function getTimeout(): int
    {
        return $this->barCodeReaderDto->timeout;
    }

    /**
     * Sets the timeout of recognition process in milliseconds.
     *
     * @code
     * $reader = new BarCodeReader("test.png", null, DecodeType::QR);
     * $reader->setTimeout(5000);
     * foreach($reader->readBarCodes() as $result)
     *    print("BarCode CodeText: ".$result->getCodeText());
     * @endcode
     * @param int $value The timeout.
     */
    public function setTimeout(int $value): void
    {
        $this->barCodeReaderDto->timeout = $value;
    }

    /**
     * Gets recognized barcodes count
     *
     * This sample shows how to read barcodes with BarCodeReader
     * @code
     * $reader = new BarCodeReader("test.png", null, [DecodeType::CODE_39, DecodeType::CODE_128]);
     * $reader->readBarCodes();
     * for($i = 0; $reader->getFoundCount() > $i; ++$i)
     *    print("BarCode CodeText: ".$reader->getFoundBarCodes()[$i]->getCodeText());
     * @endcode
     * Value: The recognized barcodes count
     */
    public function getFoundCount(): int
    {
        return sizeof($this->getFoundBarCodes());
    }

    /**
     * Gets the settings that control recognition speed and accuracy.
     * @return QualitySettings Current recognition settings.
     */
    public final function getQualitySettings(): QualitySettings
    {
        return $this->qualitySettings;
    }

    /**
     * Applies settings that control recognition speed and accuracy.
     * @code
     * $reader = new BarCodeReader("test.png", null, DecodeType::QR);
     * $reader->setQualitySettings(QualitySettings::getHighPerformance());
     * @endcode
     * @param $qualitySettings The recognition settings to apply.
     * @return void
     */
    public function setQualitySettings(QualitySettings $qualitySettings): void
    {
        $this->barCodeReaderDto->qualitySettings = $qualitySettings->getQualitySettingsDTO();
        $this->qualitySettings = new QualitySettings($this->barCodeReaderDto->qualitySettings);
    }

    /**
     * Gets the decoding settings. Enable QR Code quality calculation before recognition.
     * @code
     * $reader = new BarCodeReader("test.png", null, DecodeType::QR);
     * $reader->getBarcodeSettings()->setCalculateSymbolQuality(true);
     * foreach ($reader->readBarCodes() as $result) {
     *     echo $result->getIsoSymbolQuality()->getTwoDimensional()->getGrade(), PHP_EOL;
     * }
     * @endcode
     * @return BarcodeSettings Current decoding settings.
     */
    public function getBarcodeSettings(): BarcodeSettings
    {
        return $this->barcodeSettings;
    }

    /**
     * Sets an image and optional recognition areas.
     * @code
     * $reader = new BarCodeReader(null, null, null);
     * $reader->setBarCodeReadType(DecodeType::QR);
     * $reader->setBarCodeImage("test.png");
     * $results = $reader->readBarCodes();
     * @endcode
     * @param $imageResource The image to recognize.
     * @param $areas Optional rectangular regions of the image.
     * @throws BarcodeException If the image cannot be loaded.
     */
    public final function setBarCodeImage($imageResource, ?Rectangle ...$areas): void
    {
        try
        {
            $this->barCodeReaderDto->imageData = CommonUtility::convertImageResourceToBinary($imageResource);
            $this->barCodeReaderDto->areas = CommonUtility::convertAreasToIntArray($areas);
            if (is_null($this->barCodeReaderDto->barCodeReadType) || sizeof($this->barCodeReaderDto->barCodeReadType) == 0)
                $this->barCodeReaderDto->barCodeReadType = array(DecodeType::ALL_SUPPORTED_TYPES);
        }
        catch (Exception $ex)
        {
            throw new BarcodeException($ex->getMessage(), __FILE__, __LINE__);
        }
    }

    /**
     * Gets the decode type of the input barcode decoding
     * @returns {*}
     */
     public function getBarCodeReadType(): array
     {
         return $this->barCodeReaderDto->barCodeReadType;
     }

    /**
     * Sets the barcode types to recognize.
     * @code
     * $reader = new BarCodeReader("test.png", null, DecodeType::QR);
     * $reader->setBarCodeReadType(DecodeType::QR, DecodeType::CODE_128);
     * $results = $reader->readBarCodes();
     * @endcode
     * @param $types One or more DecodeType integer constants.
     */
    public function setBarCodeReadType(int ...$types): void
    {
        foreach ($types as $type)
            if (!is_int($type))
            {
                throw new TypeError("Argument 1 passed to BarCodeReader::setBarCodeReadType() must be of the type int");
            }
        $this->barCodeReaderDto->barCodeReadType = $types;
    }

    /**
     * @deprecated Use getBarCodeReadType() instead.
     */
    public function getBarCodeDecodeType(): array
    {
        return $this->decodeTypes;
    }

    /**
     * Exports BarCode properties to the xml-file specified
     * @param string $xmlFile The path to xml file
     * @return bool Whether or not export completed successfully.
     * Returns True in case of success; False Otherwise
     */
    public function exportToXml(string $xmlFile): bool
    {
        try
        {
            $thriftConnection = new ThriftConnection();
            $client = $thriftConnection->openConnection();
            //TODO BARCODEPHP-677 Implement the passing of license file content from PHP to Java
            $xmlData = $client->BarcodeReader_exportToXml($this->barCodeReaderDto);
            $thriftConnection->closeConnection();
            $isContentExported = $xmlData != null;
            if (!$isContentExported + (file_put_contents($xmlFile, $xmlData) === false) )
            {
                throw new RuntimeException("Failed to write file: " . $xmlFile);
            }
            return $isContentExported;
        }
        catch (\RuntimeException $ex)
        {
            throw new BarcodeException($ex->getMessage(), __FILE__, __LINE__);
        }
    }

    /**
     * Imports barcode reader properties from an XML file or HTTP resource.
     *
     * @param string $resource The path to an XML file or an HTTP resource URL.
     * @return BarCodeReader The barcode reader with imported properties.
     * @throws BarcodeException If the resource does not exist, cannot be read,
     *                          is empty, or contains invalid XML data.
     */
    public static function importFromXml(string $resource): BarCodeReader
    {
        try
        {
            if (trim($resource) === "")
            {
                throw new BarcodeException("The XML resource path cannot be empty.");
            }

            $isUrl = preg_match('~^https?://~i', $resource) === 1;

            if ($isUrl)
            {
                if (filter_var($resource, FILTER_VALIDATE_URL) === false)
                {
                    throw new BarcodeException("Invalid XML resource URL.");
                }
            }
            else
            {
                if (!file_exists($resource))
                {
                    throw new BarcodeException("XML file does not exist: " . $resource);
                }

                if (!is_file($resource))
                {
                    throw new BarcodeException("The specified path is not a file: " . $resource);
                }

                if (!is_readable($resource))
                {
                    throw new BarcodeException("XML file is not readable: " . $resource);
                }
            }

            $xmlData = @file_get_contents($resource);

            if ($xmlData === false)
            {
                throw new BarcodeException(
                    $isUrl
                        ? "Failed to read XML data from the specified URL."
                        : "Failed to read XML file: " . $resource
                );
            }

            // Remove UTF-8 BOM if present.
            if (substr($xmlData, 0, 3) === "\xEF\xBB\xBF")
            {
                $xmlData = substr($xmlData, 3);
            }

            if (trim($xmlData) === "")
            {
                throw new BarcodeException("The specified XML resource is empty.");
            }

            $thriftConnection = new ThriftConnection();
            $client = $thriftConnection->openConnection();

            try
            {
                $barCodeReaderDto = $client->BarcodeReader_importFromXml($xmlData);
            }
            finally
            {
                $thriftConnection->closeConnection();
            }

            return BarCodeReader::construct($barCodeReaderDto);
        }
        catch (BarcodeException $ex)
        {
            throw $ex;
        }
        catch (\Throwable $ex)
        {
            throw new BarcodeException($ex->getMessage(), __FILE__, __LINE__);
        }
    }

    private static function construct(BarcodeReaderDTO $barCodeReaderDto): BarCodeReader
    {
        $barcodeReader = new BarCodeReader(null, null, null);
        $barcodeReader->setBarCodeReaderDto($barCodeReaderDto);
        $barcodeReader->initFieldsFromDto();
        return $barcodeReader;
    }
}