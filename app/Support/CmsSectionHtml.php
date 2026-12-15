<?php

namespace App\Support;

class CmsSectionHtml
{
    public static function clean(?string $html, bool $inline = false): string
    {
        $config = \HTMLPurifier_Config::createDefault();
        $config->set('HTML.Allowed', $inline
            ? 'strong,b,em,i,u,br,a[href|title]'
            : 'p,br,strong,b,em,i,u,ul,ol,li,blockquote,h3,h4,a[href|title],table,thead,tbody,tr,th,td');
        $config->set('URI.AllowedSchemes', ['http' => true, 'https' => true, 'mailto' => true, 'tel' => true]);
        $config->set('Cache.DefinitionImpl', null);

        return (new \HTMLPurifier($config))->purify($html ?? '');
    }
}
