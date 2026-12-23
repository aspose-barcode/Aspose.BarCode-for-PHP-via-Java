<?php

namespace Aspose\Barcode\Generation;

/**
 * Integer constants describing Han Xin Code modes.
 * HanXinParameters::setEncodeMode() uses the separate HanXinEncodeMode constants.
 * For example, HanXinEncodeMode::UNICODE has value 3, while HanXinModes::UNICODE has value 9.
 */
class HanXinModes
{
    /**
     * <p>
     * Sequence of Numeric, Text, ECI, Binary Bytes and 4 GB18030 modes changing automatically.
     * </p>
     */
    const AUTO = 0;

    /**
     * <p>
     * Numeric mode encodes data from decimal digit set (digits 0-9, byte values 30HEX to 39HEX). Normally, 3
     * data characters are represented by 10 bit.
     * </p>
     */
    const NUMERIC = 1;

    /**
     * <p>
     * Text mode encodes data from common symbols defined in ISO/IEC 646, i.e. byte values 00 HEX to 1B HEX
     * and 20 HEX to 7F HEX.
     * </p>
     */
    const TEXT = 2;

    /**
     * <p>
     * Binary byte mode encodes binary data in any form and encodes them in their binary byte. Every byte in
     * Binary Byte mode is represented by 8 bits.
     * </p>
     */
    const BINARY = 3;

    /**
     * <p>
     * Every common Chinese Character in Region One is represented by 12 bits. Common Chinese Characters
     * in Region one includes characters whose first byte value is in the range of B0HEX to D7HEX and second
     * byte value is in the range of A1HEX to FEHEX (3760 characters), and characters whose first byte value is
     * in the range of A1HEX to A3HEX, and second byte value is in the range of A1HEX to FEHEX (282 characters),
     * and characters whose byte values are in the range of A8A1HEX to A8C0HEX (32 characters).
     * </p>
     */
    const COMMON_CHINESE_REGION_ONE = 4;

    /**
     * <p>
     * Every common Chinese Character in Region Two is represented by 12 bits. Common Chinese Characters
     * in Region Two which includes character whose first byte value is in the range of D8HEX to F7HEX, and
     * second byte value is in the range of A1HEX to FEHEX.
     * </p>
     */
    const COMMON_CHINESE_REGION_TWO = 5;

    /**
     * <p>
     * Every GB18030 2-byte Region character is represented by 15 bits. The GB18030 2-byte Region encodes
     * data from all characters (including the common Chinese Characters in Regions One and Two) in
     * GB18030 double-byte region, (i.e., Chinese characters whose first byte value is in the range of 81HEX
     * to FEHEX and second byte value is in the range of 40HEX to 7EHEX or 80HEX to FEHEX).
     * </p>
     */
    const GB_18030_TWO_BYTE = 6;

    /**
     * <p>
     * Every GB18030 4-byte Region character is represented by 21 bits. GB18030 4-byte Region encodes data
     * from all characters in GB18030 four-byte region (i.e., characters whose first byte value is in the range
     * of 81HEX to FEHEX, and second byte value is in the range of 30HEX to 39HEX, and third byte value is in the
     * range of 81HEX to FEHEX, and fourth byte value is in the range of 30HEXto 39HEX).
     * </p>
     */
    const GB_18030_FOUR_BYTE = 7;

    /**
     * <p>
     * Extended Channel Interpretation (ECI) mode
     * </p>
     */
    const ECI = 8;

    /**
     * <p>
     * Unicode mode designs a way to represent any text data reference to UTF8 encoding/charset in Han Xin Code.
     * </p>
     */
    const UNICODE = 9;

    /**
     * <p>
     * GS1 mode indicates the data represented in Han Xin Code is GS1 data of GS1 system defined by GS1
     * General Specification. Example of input string: "(01)03453120000011(17)191125(10)ABCD1234(21)10".
     * </p>
     */
    const GS_1 = 10;

    /**
     * <p>
     * URI mode indicates the data represented in Han Xin Code is Uniform Resource Identifier (URI)
     * reference to RFC 3986.
     * </p>
     */
    const URI = 11;
}