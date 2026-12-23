<?php namespace GhostChat\LiveChat\Classes;

/**
 * ScriptTag adds the one script tag to the HTML of a page. Plain functions
 * with no October CMS dependency, so they can be tested with PHP alone.
 */
class ScriptTag
{
    /**
     * @var string SCRIPT_URL is the only address this plugin ever prints
     */
    const SCRIPT_URL = 'https://api.ghostchat.dev/widget.js';

    /**
     * @var string API_ORIGIN pins the API address, so the widget still works if
     * an optimizer copies widget.js to the site's own domain
     */
    const API_ORIGIN = 'https://api.ghostchat.dev';

    /**
     * addTo puts the script tag before </body>. The page is returned as it was
     * when there is no Site ID, no </body>, or a GhostChat tag already.
     */
    public static function addTo(string $html, string $siteId, string $pluginVersion): string
    {
        $bodyEnd = strripos($html, '</body>');

        if ($bodyEnd === false || !SiteId::valid($siteId) || self::isIn($html)) {
            return $html;
        }

        return substr_replace($html, self::make($siteId, $pluginVersion) . "\n", $bodyEnd, 0);
    }

    /**
     * isIn finds a GhostChat tag that is already on the page, such as the
     * installation code pasted into the theme. A tag in an HTML comment is off.
     */
    public static function isIn(string $html): bool
    {
        if (stripos($html, 'ghostchat.dev/widget.js') === false) {
            return false;
        }

        $html = preg_replace('/<!--.*?-->/s', '', $html) ?? $html;

        return preg_match('~<script\b[^>]*\bghostchat\.dev/widget\.js~i', $html) === 1;
    }

    /**
     * make writes the same tag the GhostChat dashboard hands out, plus two
     * attributes: data-source tells this plugin from a hand-pasted tag, and
     * data-api is explained above. data-no-optimize keeps tools that combine
     * scripts from losing data-site.
     */
    protected static function make(string $siteId, string $pluginVersion): string
    {
        return '<script src="' . self::SCRIPT_URL . '"'
            . ' data-site="' . $siteId . '"'
            . ' data-source="october-' . $pluginVersion . '"'
            . ' data-api="' . self::API_ORIGIN . '"'
            . ' data-no-optimize="1" defer></script>';
    }
}
