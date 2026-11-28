<?php

/*
 * Teknoo Space.
 *
 * LICENSE
 *
 * This source file is subject to the 3-Clause BSD license
 * it is available in LICENSE file at the root of this package
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to richard@teknoo.software so we can send you a copy immediately.
 *
 *
 * @copyright   Copyright (c) EIRL Richard Déloge (https://deloge.io - richard@deloge.io)
 * @copyright   Copyright (c) SASU Teknoo Software (https://teknoo.software - contact@teknoo.software)
 *
 * @link        https://teknoo.software/applications/space Project website
 *
 * @license     http://teknoo.software/license/bsd-3         3-Clause BSD License
 * @author      Richard Déloge <richard@teknoo.software>
 */

declare(strict_types=1);

namespace Teknoo\Space\Tests\Behat\ODM;

use Doctrine\ODM\MongoDB\Repository\GridFSRepository;
use Doctrine\ODM\MongoDB\Repository\UploadOptions;
use Exception;

/**
 * @copyright Copyright (c) EIRL Richard Déloge (https://deloge.io - richard@deloge.io)
 * @copyright Copyright (c) SASU Teknoo Software (https://teknoo.software - contact@teknoo.software)
 * @author Richard Déloge <richard@teknoo.software>
 *
 * Disabled, not needed in test
 */
class GridFSMemoryRepository extends MemoryRepository implements GridFSRepository
{
    public function openDownloadStream($id)
    {
        throw new Exception('not implemented');
    }

    public function downloadToStream($id, $destination): void
    {
        throw new Exception('not implemented');
    }

    public function openUploadStream(string $filename, ?UploadOptions $uploadOptions = null)
    {
        throw new Exception('not implemented');
    }

    public function uploadFromStream(string $filename, $source, ?UploadOptions $uploadOptions = null): object
    {
        throw new Exception('not implemented');
    }

    public function uploadFromFile(
        string $source,
        ?string $filename = null,
        ?UploadOptions $uploadOptions = null,
    ): object {
        throw new Exception('not implemented');
    }
}
