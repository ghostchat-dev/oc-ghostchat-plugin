<?php namespace GhostChat\LiveChat;

use Event;
use GhostChat\LiveChat\Classes\ScriptTag;
use GhostChat\LiveChat\Models\Setting;
use System\Classes\PluginBase;
use System\Classes\PluginManager;

/**
 * Plugin adds the GhostChat chat to the pages of an October CMS site: one
 * script tag for https://api.ghostchat.dev/widget.js with the site's Site ID.
 *
 * October CMS sends nothing to GhostChat, and the plugin stores nothing but
 * its one setting.
 */
class Plugin extends PluginBase
{
    /**
     * @var string VERSION is the newest version in updates/version.yaml
     */
    const VERSION = '1.0.0';

    /**
     * pluginDetails returns information about this plugin
     */
    public function pluginDetails()
    {
        return [
            'name' => 'GhostChat',
            'description' => 'Adds GhostChat live chat to the pages of your site.',
            'author' => 'GhostChat',
            'icon' => 'ph ph-ghost',
            'homepage' => 'https://ghostchat.dev'
        ];
    }

    /**
     * registerPermissions for the settings page
     */
    public function registerPermissions()
    {
        return [
            'ghostchat.livechat.access_settings' => [
                'label' => 'Manage GhostChat settings',
                'tab' => 'GhostChat',
                'order' => 500
            ]
        ];
    }

    /**
     * registerSettings adds the settings page
     */
    public function registerSettings()
    {
        return [
            'settings' => [
                'label' => 'GhostChat',
                'description' => 'Add live chat to your site.',
                'category' => 'CATEGORY_CMS',
                'icon' => 'ph ph-ghost',
                'class' => Setting::class,
                'permissions' => ['ghostchat.livechat.access_settings'],
                'order' => 500,
                'keywords' => 'live chat widget'
            ]
        ];
    }

    /**
     * boot listens for finished pages. October CMS fires this event only for
     * the HTML of a CMS page, so the backend, AJAX handlers and responses made
     * in code never load the chat.
     */
    public function boot()
    {
        Event::listen('cms.page.postProcessContent', function ($controller, $url, $page, &$content) {
            // Another plugin's listener can replace the content before this one runs
            if (!is_string($content)) {
                return;
            }

            // A plugin that is off for one site of a multisite install is still booted there
            if (PluginManager::instance()->isDisabled($this)) {
                return;
            }

            $content = ScriptTag::addTo($content, (string) Setting::get('ghostchat_site_id'), self::VERSION);
        });
    }
}
