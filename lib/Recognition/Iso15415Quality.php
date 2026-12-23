<?php

namespace Aspose\Barcode\Recognition;

use Aspose\Barcode\Bridge\Iso15415QualityDTO;
use Aspose\Barcode\Internal\BarcodeException;
use Aspose\Barcode\Internal\Communicator;
use Exception;

/**
 * Stores ISO/IEC 15415 barcode quality grades.
 */
class Iso15415Quality implements Communicator
{
    private Iso15415QualityDTO $iso15415QualityDTO;

    /**
     * @return Iso15415QualityDTO instance
     */
    private function getIso15415QualityDTO(): Iso15415QualityDTO
    {
        return $this->iso15415QualityDTO;
    }

    /**
     * @param Iso15415QualityDTO $iso15415QualityDTO
     */
    private function setIso15415QualityDTO(Iso15415QualityDTO $iso15415QualityDTO): void
    {
        $this->iso15415QualityDTO = $iso15415QualityDTO;
    }

    function __construct(Iso15415QualityDTO $iso15415QualityDTO)
    {
        $this->iso15415QualityDTO = $iso15415QualityDTO;
        $this->obtainDto();
        $this->initFieldsFromDto();
    }

    public function obtainDto(...$args)
    {
// TODO: Implement obtainDto() method.
    }

    public function initFieldsFromDto(): void
    {
// No nested wrapper fields.
    }

    /**
     * Gets the overall barcode quality grade according to ISO/IEC 15415.
     *
     * @return float The overall quality grade from 0 (lowest) to 4 (highest).
     */
    public function getGrade(): float
    {
        try {
            return $this->getIso15415QualityDTO()->grade;
        } catch (Exception $ex) {
            throw new BarcodeException($ex->getMessage(), __FILE__, __LINE__);
        }
    }

    public function setGrade(float $value): void
    {
        try {
            $this->getIso15415QualityDTO()->grade = $value;
        } catch (Exception $ex) {
            throw new BarcodeException($ex->getMessage(), __FILE__, __LINE__);
        }
    }

    /**
     * Gets the decode grade indicating whether the barcode can be decoded using the reference decode algorithm.
     *
     * @return float The decode quality grade.
     */
    public function getDecode(): float
    {
        try {
            return $this->getIso15415QualityDTO()->decode;
        } catch (Exception $ex) {
            throw new BarcodeException($ex->getMessage(), __FILE__, __LINE__);
        }
    }

    public function setDecode(float $value): void
    {
        try {
            $this->getIso15415QualityDTO()->decode = $value;
        } catch (Exception $ex) {
            throw new BarcodeException($ex->getMessage(), __FILE__, __LINE__);
        }
    }

    /**
     * Gets the symbol contrast grade based on the difference between maximum and minimum reflectance.
     *
     * @return float The symbol contrast quality grade.
     */
    public function getSymbolContrast(): float
    {
        try {
            return $this->getIso15415QualityDTO()->symbolContrast;
        } catch (Exception $ex) {
            throw new BarcodeException($ex->getMessage(), __FILE__, __LINE__);
        }
    }

    public function setSymbolContrast(float $value): void
    {
        try {
            $this->getIso15415QualityDTO()->symbolContrast = $value;
        } catch (Exception $ex) {
            throw new BarcodeException($ex->getMessage(), __FILE__, __LINE__);
        }
    }

    /**
     * Gets the modulation grade based on variations in reflectance contrast between barcode modules.
     *
     * @return float The modulation quality grade.
     */
    public function getModulation(): float
    {
        try {
            return $this->getIso15415QualityDTO()->modulation;
        } catch (Exception $ex) {
            throw new BarcodeException($ex->getMessage(), __FILE__, __LINE__);
        }
    }

    public function setModulation(float $value): void
    {
        try {
            $this->getIso15415QualityDTO()->modulation = $value;
        } catch (Exception $ex) {
            throw new BarcodeException($ex->getMessage(), __FILE__, __LINE__);
        }
    }

    /**
     * Gets the fixed pattern damage grade based on defects in the barcode's fixed patterns.
     *
     * @return float The fixed pattern damage quality grade.
     */
    public function getFixedPatternDamage(): float
    {
        try {
            return $this->getIso15415QualityDTO()->fixedPatternDamage;
        } catch (Exception $ex) {
            throw new BarcodeException($ex->getMessage(), __FILE__, __LINE__);
        }
    }

    public function setFixedPatternDamage(float $value): void
    {
        try {
            $this->getIso15415QualityDTO()->fixedPatternDamage = $value;
        } catch (Exception $ex) {
            throw new BarcodeException($ex->getMessage(), __FILE__, __LINE__);
        }
    }

    /**
     * Gets the axial nonuniformity grade based on differences in module spacing along the two axes.
     *
     * @return float The axial nonuniformity quality grade.
     */
    public function getAxialNonuniformity(): float
    {
        try {
            return $this->getIso15415QualityDTO()->axialNonuniformity;
        } catch (Exception $ex) {
            throw new BarcodeException($ex->getMessage(), __FILE__, __LINE__);
        }
    }

    public function setAxialNonuniformity(float $value): void
    {
        try {
            $this->getIso15415QualityDTO()->axialNonuniformity = $value;
        } catch (Exception $ex) {
            throw new BarcodeException($ex->getMessage(), __FILE__, __LINE__);
        }
    }

    /**
     * Gets the grid nonuniformity grade based on deviations of module positions from the ideal grid.
     *
     * @return float The grid nonuniformity quality grade.
     */
    public function getGridNonuniformity(): float
    {
        try {
            return $this->getIso15415QualityDTO()->gridNonuniformity;
        } catch (Exception $ex) {
            throw new BarcodeException($ex->getMessage(), __FILE__, __LINE__);
        }
    }

    public function setGridNonuniformity(float $value): void
    {
        try {
            $this->getIso15415QualityDTO()->gridNonuniformity = $value;
        } catch (Exception $ex) {
            throw new BarcodeException($ex->getMessage(), __FILE__, __LINE__);
        }
    }

    /**
     * Gets the unused error correction grade based on the remaining error correction capacity.
     *
     * @return float The unused error correction quality grade.
     */
    public function getUnusedErrorCorrection(): float
    {
        try {
            return $this->getIso15415QualityDTO()->unusedErrorCorrection;
        } catch (Exception $ex) {
            throw new BarcodeException($ex->getMessage(), __FILE__, __LINE__);
        }
    }

    public function setUnusedErrorCorrection(float $value): void
    {
        try {
            $this->getIso15415QualityDTO()->unusedErrorCorrection = $value;
        } catch (Exception $ex) {
            throw new BarcodeException($ex->getMessage(), __FILE__, __LINE__);
        }
    }

    /**
     * Gets the horizontal print growth quality grade.
     *
     * @return float The horizontal print growth quality grade from 0 (lowest) to 4 (highest).
     */
    public function getPrintGrowthX(): float
    {
        try {
            return $this->getIso15415QualityDTO()->printGrowthX;
        } catch (Exception $ex) {
            throw new BarcodeException($ex->getMessage(), __FILE__, __LINE__);
        }
    }

    public function setPrintGrowthX(float $value): void
    {
        try {
            $this->getIso15415QualityDTO()->printGrowthX = $value;
        } catch (Exception $ex) {
            throw new BarcodeException($ex->getMessage(), __FILE__, __LINE__);
        }
    }

    /**
     * Gets the vertical print growth quality grade.
     *
     * @return float The vertical print growth quality grade from 0 (lowest) to 4 (highest).
     */
    public function getPrintGrowthY(): float
    {
        try {
            return $this->getIso15415QualityDTO()->printGrowthY;
        } catch (Exception $ex) {
            throw new BarcodeException($ex->getMessage(), __FILE__, __LINE__);
        }
    }

    public function setPrintGrowthY(float $value): void
    {
        try {
            $this->getIso15415QualityDTO()->printGrowthY = $value;
        } catch (Exception $ex) {
            throw new BarcodeException($ex->getMessage(), __FILE__, __LINE__);
        }
    }

    /**
     * Gets additional quality grades, including symbology-specific checks.
     *
     * @return array
     * <string, float>|null A map containing quality check names and their grades.
     */
    public function getDetailedGrades(): ?array
    {
        try {
            return $this->getIso15415QualityDTO()->detailedGrades;
        } catch (Exception $ex) {
            throw new BarcodeException($ex->getMessage(), __FILE__, __LINE__);
        }
    }

    /**
     * Sets additional quality grades, including symbology-specific checks.
     *
     * @param array
     * <string, float>|null $value
     */
    public function setDetailedGrades(?array $value): void
    {
        try {
            $this->getIso15415QualityDTO()->detailedGrades = $value;
        } catch (Exception $ex) {
            throw new BarcodeException($ex->getMessage(), __FILE__, __LINE__);
        }
    }
}