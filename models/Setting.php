<?php namespace GhostChat\LiveChat\Models;

use GhostChat\LiveChat\Classes\SiteId;
use October\Rain\Exception\ValidationException;
use System\Models\SettingModel;

/**
 * Setting holds the plugin's one setting, the Site ID.
 *
 * The attribute is not called site_id, because October CMS keeps that name for
 * its own multisite column.
 */
class Setting extends SettingModel
{
    use \October\Rain\Database\Traits\Validation;

    /**
     * @var string settingsCode is a unique code
     */
    public $settingsCode = 'ghostchat_livechat_settings';

    /**
     * @var string settingsFields definitions
     */
    public $settingsFields = 'fields.yaml';

    /**
     * @var array rules for validation, see beforeValidate
     */
    public $rules = [];

    /**
     * beforeValidate keeps only the Site ID of a pasted installation code. An
     * empty field turns the chat off, and anything else is refused.
     */
    public function beforeValidate()
    {
        $input = $this->ghostchat_site_id ?? '';
        $isEmpty = is_string($input) && trim($input) === '';
        $siteId = $isEmpty ? '' : SiteId::fromInput($input);

        if ($siteId === null) {
            throw new ValidationException([
                'ghostchat_site_id' => __('Paste the Site ID from your GhostChat dashboard, or the whole installation code.')
            ]);
        }

        $this->ghostchat_site_id = $siteId;
    }
}
