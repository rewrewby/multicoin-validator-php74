<?php

declare(strict_types=1);

namespace Multicoin\AddressValidator\Tests\Unit\Utils;

use Multicoin\AddressValidator\Utils\Base58;
use PHPUnit\Framework\TestCase;

class Base58Test extends TestCase
{
    public function testDecodeValidInput(): void
    {
        $input = '3yZe7d';
        $result = Base58::decode($input);
        
        $this->assertIsString($result);
        $this->assertNotNull($result);
    }

    public function testDecodeInvalidInput(): void
    {
        $input = '0OIl'; // Contains invalid characters
        $result = Base58::decode($input);
        
        $this->assertNull($result);
    }

    public function testDecodeEmptyString(): void
    {
        $result = Base58::decode('');
        
        $this->assertNull($result);
    }

    public function testEncodeDecodeRoundTrip(): void
    {
        $original = 'hello world';
        $encoded = Base58::encode($original);
        $decoded = Base58::decode($encoded);
        
        $this->assertEquals($original, $decoded);
    }

    public function testIsValidWithValidString(): void
    {
        $validBase58 = 'StV1DL6CwTryKyV';
        
        $this->assertTrue(Base58::isValid($validBase58));
    }

    public function testIsValidWithInvalidString(): void
    {
        $invalidBase58 = 'StV1DL6CwTryKyV0'; // Contains '0' which is invalid
        
        $this->assertFalse(Base58::isValid($invalidBase58));
    }

    public function testIsValidWithEmptyString(): void
    {
        $this->assertFalse(Base58::isValid(''));
    }

    public function testEncodeEmptyString(): void
    {
        $result = Base58::encode('');
        
        $this->assertEquals('', $result);
    }

    public function testDecodeWithLeadingZeros(): void
    {
        $input = '11234'; // Leading '1's represent zeros
        $result = Base58::decode($input);
        
        $this->assertNotNull($result);
        $this->assertEquals("\x00\x00", substr($result, 0, 2));
    }

    public function testHasValidChecksumAtAnyLength(): void
    {
        // Bitcoin: 25 bytes, one-byte version
        $bitcoin = Base58::decode('1BvBMSEYstWetqTFn5Au4m4GFg7xJaNVN2');
        $this->assertSame(25, strlen($bitcoin));
        $this->assertTrue(Base58::hasValidChecksum($bitcoin));

        // Zcash t-address: 26 bytes, two-byte version
        $zcash = Base58::decode('t1fmcRCyteET7brddDxxDTEkYoFwGyYJmZv');
        $this->assertSame(26, strlen($zcash));
        $this->assertTrue(Base58::hasValidChecksum($zcash));

        // One bit off in the payload or in the checksum
        $this->assertFalse(Base58::hasValidChecksum(substr($zcash, 0, 5) . chr(ord($zcash[5]) ^ 1) . substr($zcash, 6)));
        $this->assertFalse(Base58::hasValidChecksum(substr($zcash, 0, -1) . chr(ord(substr($zcash, -1)) ^ 1)));

        // Nothing but a checksum, or less
        $this->assertFalse(Base58::hasValidChecksum(''));
        $this->assertFalse(Base58::hasValidChecksum(substr($zcash, -4)));
    }

    public function testValidateBitcoinChecksumStaysAt25Bytes(): void
    {
        $this->assertTrue(Base58::validateBitcoinChecksum('1BvBMSEYstWetqTFn5Au4m4GFg7xJaNVN2'));
        $this->assertFalse(Base58::validateBitcoinChecksum('t1fmcRCyteET7brddDxxDTEkYoFwGyYJmZv'));
    }
}
