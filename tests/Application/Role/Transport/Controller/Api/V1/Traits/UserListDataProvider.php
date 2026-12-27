<?php

declare(strict_types=1);

namespace App\Tests\Application\Role\Transport\Controller\Api\V1\Traits;

use Generator;
use Symfony\Component\HttpFoundation\Response;

/**
 * @package App\Tests
 */
trait UserListDataProvider
{
    /**
     * @return Generator<array{0: string, 1: string, 2: int}>
     */
    public static function dataProviderTestThatActionWorksAsExpected(): Generator
    {
        yield ['john', 'password', Response::HTTP_FORBIDDEN];
        yield ['john-logged', 'password-logged', Response::HTTP_FORBIDDEN];
        yield ['john-api', 'password-api', Response::HTTP_FORBIDDEN];
        yield ['john-user', 'password-user', Response::HTTP_FORBIDDEN];
        yield ['john-admin', 'password-admin', Response::HTTP_OK];
        yield ['john-root', 'password-root', Response::HTTP_OK];
    }
}
