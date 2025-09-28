<?php

/**
 * @author    Andreas Fischer <bantu@phpbb.com>
 * @copyright 2015 Andreas Fischer
 * @license   http://www.opensource.org/licenses/mit-license.html  MIT License
 */

declare(strict_types=1);

namespace phpseclib3\Tests\Functional\Net;

use phpseclib3\Net\SFTP\Stream;

class SFTPCopyTest extends SFTPTestCase
{
    public static function setUpBeforeClass(): void
    {
        Stream::register();
        parent::setUpBeforeClass();
    }

    public function testCopyExtensionSupport(): void
    {
        $support = $this->sftp->getSupportedExtensions();
        $this->assertArrayHasKey('copy-data', $support, 'Server not support copy-data extensions.');
        $this->assertTrue(boolval($support['copy-data']), 'Server not support copy-data extensions.');
    }
}
