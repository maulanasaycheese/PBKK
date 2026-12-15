<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;

class Laporan extends BaseController
{
    public function index()
    {
        $status = trim((string) $this->request->getGet('status'));
        $from   = trim((string) $this->request->getGet('from'));
        $to     = trim((string) $this->request->getGet('to'));
        $model  = new OrderModel();

        if ($status !== '') {
            $model->where('status', $status);
        }
        if ($from !== '') {
            $model->where('DATE(created_at) >=', $from);
        }
        if ($to !== '') {
            $model->where('DATE(created_at) <=', $to);
        }

        $orders = $model->orderBy('created_at', 'DESC')->findAll();
        $omzet  = array_sum(array_map(
            static fn (array $order): int => $order['status'] === 'selesai' ? (int) $order['total'] : 0,
            $orders
        ));

        return view('admin/laporan_index', [
            'title'  => 'Laporan Transaksi | RasaKita Admin',
            'orders' => $orders,
            'status' => $status,
            'from'   => $from,
            'to'     => $to,
            'omzet'  => $omzet,
            'total'  => count($orders),
            'selesai' => count(array_filter($orders, static fn (array $order): bool => $order['status'] === 'selesai')),
        ]);
    }
}
