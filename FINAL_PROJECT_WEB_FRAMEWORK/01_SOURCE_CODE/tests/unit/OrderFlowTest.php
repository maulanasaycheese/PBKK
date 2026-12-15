<?php

use App\Models\OrderModel;
use CodeIgniter\Test\CIUnitTestCase;

final class OrderFlowTest extends CIUnitTestCase
{
    public function testAllowedStatusTransitions(): void
    {
        $this->assertSame(['menunggu_verifikasi', 'dibatalkan'], OrderModel::ALUR['menunggu_pembayaran']);
        $this->assertSame(['diproses', 'menunggu_pembayaran', 'dibatalkan'], OrderModel::ALUR['menunggu_verifikasi']);
        $this->assertSame(['dikirim', 'dibatalkan'], OrderModel::ALUR['diproses']);
        $this->assertSame(['selesai'], OrderModel::ALUR['dikirim']);
    }

    public function testFinalStatusesCannotChange(): void
    {
        $this->assertSame([], OrderModel::ALUR['selesai']);
        $this->assertSame([], OrderModel::ALUR['dibatalkan']);
    }
}
