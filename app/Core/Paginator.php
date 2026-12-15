<?php
declare(strict_types=1);

namespace App\Core;

class Paginator
{
    public int $total;
    public int $perPage;
    public int $currentPage;
    public int $totalPages;
    public int $offset;

    public function __construct(int $total, int $perPage = 12, int $currentPage = 1)
    {
        $this->total = max(0, $total);
        $this->perPage = max(1, $perPage);
        $this->totalPages = max(1, (int) ceil($this->total / $this->perPage));
        $this->currentPage = max(1, min($currentPage, $this->totalPages));
        $this->offset = ($this->currentPage - 1) * $this->perPage;
    }

    public function hasPages(): bool
    {
        return $this->totalPages > 1;
    }
}
