<?php

declare(strict_types=1);

namespace Mosend\Tests;

use Mosend\Exception\ErrorFactory;
use Mosend\Pagination\Paginator;
use PHPUnit\Framework\TestCase;

/** Las formas reales de la API: antes contactos y destinatarios salían mal. */
final class PaginacionRealTest extends TestCase
{
    public function testContactosConItemsYTotal(): void
    {
        $p = Paginator::page(['items' => [['id' => 'c1'], ['id' => 'c2']], 'total' => 3, 'page' => 1, 'pageSize' => 2]);
        self::assertSame(['c1', 'c2'], array_column($p['data'], 'id'));
        self::assertTrue($p['hasNextPage']);
        $ultima = Paginator::page(['items' => [['id' => 'c3']], 'total' => 3, 'page' => 2, 'pageSize' => 2]);
        self::assertFalse($ultima['hasNextPage']);
    }

    public function testItemsConNextCursor(): void
    {
        $p = Paginator::page(['items' => [['id' => 'r1']], 'nextCursor' => 'r1']);
        self::assertSame('r1', $p['endCursor']);
        self::assertTrue($p['hasNextPage']);
        self::assertFalse(Paginator::page(['items' => [], 'nextCursor' => null])['hasNextPage']);
    }

    public function testCodigoPropioDeMosend(): void
    {
        $e = ErrorFactory::build(400, ['statusCode' => 400, 'error' => 'Bad Request', 'code' => 'TRIAL_EXPIRED', 'message' => 'x'], null, null);
        self::assertSame('TRIAL_EXPIRED', $e->getErrorCode());
    }
}
