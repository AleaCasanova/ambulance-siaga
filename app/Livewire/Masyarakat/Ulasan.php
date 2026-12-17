<?php

namespace App\Livewire\Masyarakat;

use App\Models\Rating;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;
use Livewire\WithPagination;

class Ulasan extends Component
{
    use WithPagination;

    // Filter, Sorting & Toggle Tampilan Ringkas
    public string $ratingFilter = 'all';
    public string $statusFilter = 'all';
    public string $sortBy = 'latest';
    public bool $showAll = false;

    // Form Kirim Ulasan Publik
    public string $feedbackNama = '';
    public string $feedbackPeran = 'Keluarga Pasien';
    public string $feedbackLokasi = '';
    public int $feedbackSkor = 5;
    public string $feedbackPesan = '';
    public string $feedbackWebsite = ''; // Honeypot anti-bot
    public ?string $feedbackSuccessMessage = null;

    public function mount(): void
    {
        if (auth()->check()) {
            $this->feedbackNama = (string) auth()->user()->name;
        }
    }

    public function updatedRatingFilter(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatedSortBy(): void
    {
        $this->resetPage();
    }

    public function setRatingFilter(string $filter): void
    {
        $this->ratingFilter = $filter;
        $this->resetPage();
    }

    public function setStatusFilter(string $filter): void
    {
        $this->statusFilter = $filter;
        $this->resetPage();
    }

    public function toggleShowAll(): void
    {
        $this->showAll = ! $this->showAll;
        $this->resetPage();
    }

    public function kirimUlasan(): void
    {
        // 1. Honeypot: bot yang mengisi field tersembunyi langsung diabaikan
        if (trim($this->feedbackWebsite) !== '') {
            $this->reset(['feedbackPesan', 'feedbackWebsite']);
            $this->feedbackSuccessMessage = 'Terima kasih atas masukan Anda.';
            return;
        }

        $this->validate([
            'feedbackNama' => 'required|string|min:3|max:100',
            'feedbackPeran' => 'required|in:Keluarga Pasien,Pasien,Donatur,Relawan Medis,Masyarakat Umum',
            'feedbackLokasi' => 'nullable|string|max:80',
            'feedbackPesan' => 'required|string|min:10|max:500',
            'feedbackSkor' => 'required|integer|min:1|max:5',
        ], [
            'feedbackNama.required' => 'Nama lengkap atau inisial wajib diisi.',
            'feedbackNama.min' => 'Nama minimal 3 karakter.',
            'feedbackPesan.required' => 'Pesan ulasan layanan wajib diisi.',
            'feedbackPesan.min' => 'Tuliskan ulasan minimal 10 karakter agar informatif.',
        ]);

        // 2. Filter anti-tautan & kata spam/judi
        $combinedText = strtolower($this->feedbackNama . ' ' . $this->feedbackPesan);
        if (preg_match('/(https?:\/\/|www\.|bit\.ly|t\.me|wa\.me|\.[a-z]{2,4}\/)/i', $combinedText)) {
            $this->addError('feedbackPesan', 'Ulasan tidak boleh berisi tautan atau URL.');
            return;
        }

        $blockedKeywords = ['slot', 'gacor', 'maxwin', 'togel', 'judol', 'casino', 'poker', 'pinjol', 'zeus', 'sbobet'];
        foreach ($blockedKeywords as $word) {
            if (str_contains($combinedText, $word)) {
                $this->addError('feedbackPesan', 'Ulasan mengandung kata yang tidak diizinkan.');
                return;
            }
        }

        // 3. Rate Limiting (maks 1 ulasan tiap 5 menit & maks 3 ulasan/hari per user atau IP)
        $actorKey = auth()->check() ? 'user_' . auth()->id() : 'ip_' . request()->ip();
        $cooldownKey = 'ulasan_cooldown:' . $actorKey;
        $dailyKey = 'ulasan_daily:' . $actorKey;

        if (RateLimiter::tooManyAttempts($cooldownKey, 1)) {
            $seconds = RateLimiter::availableIn($cooldownKey);
            $minutes = max(1, (int) ceil($seconds / 60));
            $this->addError('feedbackPesan', "Mohon tunggu sekitar {$minutes} menit sebelum mengirim ulasan berikutnya untuk mencegah spam.");
            return;
        }

        if (RateLimiter::tooManyAttempts($dailyKey, 3)) {
            $this->addError('feedbackPesan', 'Anda telah mencapai batas maksimal 3 ulasan dalam 24 jam terakhir.');
            return;
        }

        // 4. Anti-duplikasi teks persis sama dalam 24 jam terakhir
        $cleanMessage = trim(preg_replace('/\s+/', ' ', strip_tags($this->feedbackPesan)));
        $isDuplicate = Rating::where('created_at', '>=', now()->subDay())
            ->whereRaw('LOWER(TRIM(ulasan)) = ?', [mb_strtolower($cleanMessage)])
            ->exists();

        if ($isDuplicate) {
            $this->addError('feedbackPesan', 'Ulasan serupa sudah pernah dikirim sebelumnya.');
            return;
        }

        Rating::create([
            'nama_pengirim' => trim(strip_tags($this->feedbackNama)),
            'peran_pengirim' => $this->feedbackPeran,
            'asal_kota' => trim(strip_tags($this->feedbackLokasi)) ?: 'Indonesia',
            'skor' => $this->feedbackSkor,
            'ulasan' => $cleanMessage,
            'user_id' => auth()->check() ? auth()->id() : null,
            'is_published' => true,
            'ip_address' => request()->ip(),
        ]);

        RateLimiter::hit($cooldownKey, 300);
        RateLimiter::hit($dailyKey, 86400);

        $this->reset(['feedbackLokasi', 'feedbackPesan', 'feedbackWebsite']);
        if (! auth()->check()) {
            $this->feedbackNama = '';
        }
        $this->feedbackSkor = 5;
        $this->ratingFilter = 'all';
        $this->statusFilter = 'all';
        $this->sortBy = 'latest';
        $this->resetPage();
        $this->feedbackSuccessMessage = 'Terima kasih! Ulasan Anda sudah langsung ditampilkan di daftar ulasan.';
    }

    public function render()
    {
        $basePublished = Rating::published()
            ->whereNotNull('ulasan')
            ->where('ulasan', '!=', '');

        $totalReviews = (clone $basePublished)->count();
        $averageRating = $totalReviews > 0
            ? round((float) (clone $basePublished)->avg('skor'), 1)
            : 5.0;

        // Distribusi bintang 5..1 ala Play Store
        $countsByStar = (clone $basePublished)
            ->selectRaw('skor, COUNT(*) as total')
            ->groupBy('skor')
            ->pluck('total', 'skor');

        $ratingBreakdown = [];
        for ($star = 5; $star >= 1; $star--) {
            $count = (int) ($countsByStar[$star] ?? 0);
            $ratingBreakdown[$star] = [
                'count' => $count,
                'percent' => $totalReviews > 0 ? (int) round(($count / $totalReviews) * 100) : 0,
            ];
        }

        $repliedCount = (clone $basePublished)->whereNotNull('admin_reply')->where('admin_reply', '!=', '')->count();

        $query = (clone $basePublished)->with(['user', 'pemesanan', 'replier']);

        if (in_array($this->ratingFilter, ['5', '4'], true)) {
            $query->where('skor', (int) $this->ratingFilter);
        } elseif ($this->ratingFilter === 'low') {
            $query->where('skor', '<=', 3);
        }

        if ($this->statusFilter === 'replied') {
            $query->whereNotNull('admin_reply')->where('admin_reply', '!=', '');
        } elseif ($this->statusFilter === 'unreplied') {
            $query->where(fn ($q) => $q->whereNull('admin_reply')->orWhere('admin_reply', ''));
        }

        match ($this->sortBy) {
            'highest' => $query->orderByDesc('skor')->orderByDesc('created_at'),
            'lowest' => $query->orderBy('skor')->orderByDesc('created_at'),
            default => $query->orderByDesc('created_at'),
        };

        $filteredTotal = (clone $query)->count();
        $reviews = $this->showAll
            ? $query->paginate(9)
            : $query->take(3)->get();

        return view('livewire.masyarakat.ulasan', [
            'reviews' => $reviews,
            'filteredTotal' => $filteredTotal,
            'averageRating' => $averageRating,
            'totalReviews' => $totalReviews,
            'repliedCount' => $repliedCount,
            'ratingBreakdown' => $ratingBreakdown,
        ])->layout('layouts.blank');
    }
}
