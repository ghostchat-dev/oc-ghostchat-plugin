<?php namespace GhostChat\LiveChat\Classes;

/**
 * SiteId finds the Site ID in what was typed or pasted. Plain functions with
 * no October CMS dependency, so they can be tested with PHP alone.
 *
 * The Site ID is public (every page with the chat carries it) and grants no
 * access to a GhostChat account.
 */
class SiteId
{
    /**
     * @var int MAX_INPUT leaves room for a pasted installation code. A Site ID
     * itself is 24 to 28 characters.
     */
    const MAX_INPUT = 2000;

    /**
     * @var string PATTERN is "cl" plus 22 to 26 letters or digits
     */
    const PATTERN = '/\Acl[a-z0-9]{22,26}\z/i';

    /**
     * valid checks for a bare Site ID
     */
    public static function valid($value): bool
    {
        return is_string($value) && preg_match(self::PATTERN, $value) === 1;
    }

    /**
     * fromInput takes the bare Site ID or the whole installation code
     * (<script ... data-site="cl..."></script>) and returns the Site ID. Null
     * when neither is found, or when the code names more than one Site ID.
     */
    public static function fromInput($value): ?string
    {
        if (!is_string($value)) {
            return null;
        }

        $value = trim(html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        if ($value === '' || strlen($value) > self::MAX_INPUT) {
            return null;
        }

        if (self::valid($value)) {
            return $value;
        }

        // A Site ID only mentioned in an HTML comment is not the code
        $value = preg_replace('/<!--.*?-->/s', '', $value) ?? '';

        preg_match_all('/(?<![A-Za-z0-9_:-])data-site\s*=\s*["\']?\s*(cl[a-z0-9]{22,26})(?![a-z0-9])/i', $value, $matches);
        $found = array_values(array_unique($matches[1]));

        return count($found) === 1 ? $found[0] : null;
    }
}
