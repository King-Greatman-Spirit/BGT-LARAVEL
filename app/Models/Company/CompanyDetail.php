<?php

namespace App\Models\Company;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CompanyDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_name',
        'website_address',
        'email',
        'phone_number',
        'address',
        'postal_code',
        'logo',
        'vision',
        'social_links',
    ];

    protected function casts(): array
    {
        return [
            'social_links' => 'array',
        ];
    }

    public function getTwitterAttribute() { return $this->getSocialLink('Twitter'); }
    public function getFacebookAttribute() { return $this->getSocialLink('Facebook'); }
    public function getInstagramAttribute() { return $this->getSocialLink('Instagram'); }
    public function getLinkedinAttribute() { return $this->getSocialLink('LinkedIn'); }
    public function getYoutubeAttribute() { return $this->getSocialLink('YouTube'); }
    public function getWhatsappAttribute() { return $this->getSocialLink('WhatsApp'); }

    private function getSocialLink($platform)
    {
        $socialLinks = $this->social_links ?? [];
        foreach ($socialLinks as $link) {
            if (strtolower($link['platform'] ?? '') === strtolower($platform)) {
                return $link['url'] ?? null;
            }
        }
        return null;
    }
}
