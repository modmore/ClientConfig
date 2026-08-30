<?php
/** Run with: php tests/manager-translations.php (no MODX installation required). */
error_reporting(E_ALL);
set_error_handler(function ($severity, $message, $file, $line) {
    throw new ErrorException($message, 0, $severity, $file, $line);
});

$assertions = 0;
function same($expected, $actual, $message) {
    global $assertions;
    $assertions++;
    if ($expected !== $actual) {
        throw new RuntimeException($message . '\nExpected: ' . var_export($expected, true) . '\nActual: ' . var_export($actual, true));
    }
}

// Only the MODX infrastructure is stubbed; the service, controller and save
// processor below are the production classes. Topic fixtures model two manager
// languages. MODX sets cultureKey to the manager language before these entry
// points run; the selected website context does not control the form language.
class TestLexicon {
    public $loaded = array();
    private $language;
    private $entries = array('clientconfig.label' => 'Label', 'clientconfig.field_is_required' => 'Required');
    public function __construct($language) { $this->language = $language; }
    public function load($topic) {
        $this->loaded[] = $topic;
        if ($topic === $this->language . ':website:settings') {
            $this->entries += $this->language === 'de' ? array(
                'website.group' => 'Darstellung', 'website.group.desc' => 'Darstellung bearbeiten',
                'website.font' => 'Schrift', 'website.font.desc' => 'Schrift auswählen',
                'website.normal' => 'Normal', 'website.italic' => 'Kursiv',
                'website.delimiters' => 'Text || mit == Zeichen', 'website.empty' => '', 'website.zero' => '0',
            ) : array(
                'website.group' => 'Appearance', 'website.group.desc' => 'Edit appearance',
                'website.font' => 'Font', 'website.font.desc' => 'Choose a font',
                'website.normal' => 'Normal', 'website.italic' => 'Italic',
                'website.delimiters' => 'Text || with == delimiters', 'website.empty' => '', 'website.zero' => '0',
            );
        }
    }
    public function exists($key, $language) { same($this->language, $language, 'Lookup uses the resolved manager language'); return array_key_exists($key, $this->entries); }
    public function process($key, $params, $language) { return $this->exists($key, $language) ? $this->entries[$key] : $key; }
}
class TestQuery {
    public function sortby($field, $direction) {}
}
class TestRecord {
    public $data;
    public $items = array();
    public $saved = false;
    public function __construct($data) { $this->data = $data; }
    public function toArray() { return $this->data; }
    public function get($key) { return $this->data[$key]; }
    public function set($key, $value) { $this->data[$key] = $value; }
    public function getMany($relation, $query) { return $this->items; }
    public function save() { $this->saved = true; }
}
class cgSetting extends TestRecord {}
class modContext extends TestRecord {
    public function toJSON() { return json_encode($this->data); }
}
class TestParser {
    public $calls = 0;
    public function processElementTags($prefix, &$text, $processUncacheable, $removeUnprocessed) {
        $this->calls++;
        // Stand in for the existing administrator-enabled dynamic option source.
        $text = str_replace('[[dynamicOptions]]', '%website.italic==italic', $text);
    }
}
class TestCache {
    public function delete($key, $options) {}
}
class xPDO { const OPT_CACHE_KEY = 'cache_key'; }
class modX {
    public $lexicon;
    public $clientconfig;
    public $groups = array();
    public $parser;
    public $error;
    public $config = array('clientconfig.lexicon_topics' => ' website:settings, , website:extra ', 'manager_language' => 'fr');
    public function __construct($language) { $this->config['cultureKey'] = $language; $this->lexicon = new TestLexicon($language); $this->parser = new TestParser(); }
    public function getOption($key, $options = null, $default = null, $skipEmpty = false) { return isset($this->config[$key]) && (!$skipEmpty || $this->config[$key] !== '') ? $this->config[$key] : $default; }
    public function addPackage($name, $path) {}
    public function lexicon($key, $params = array(), $language = '') { return $this->lexicon->process($key, $params, $language !== '' ? $language : $this->config['cultureKey']); }
    public function newQuery($class) { return new TestQuery(); }
    public function getCollection($class, $query) { return $this->groups; }
    public function getParser() { return $this->parser; }
    public function getObject($class, $criteria) {
        if ($class === 'modContext') { return new modContext(array('key' => $criteria['key'], 'cultureKey' => 'fr')); }
        foreach ($this->groups as $group) {
            foreach ($group->items as $setting) {
                if ($setting->get('key') === $criteria['key']) { return $setting; }
            }
        }
        return null;
    }
    public function getCacheManager() { return new TestCache(); }
    public function invokeEvent($event) {}
}
class modExtraManagerController {
    public $modx;
    public $html = array();
    public function __construct($modx) { $this->modx = $modx; }
    public function addHtml($html) { $this->html[] = $html; }
}
class modProcessor {
    public $modx;
    public $errors = array();
    public function __construct($modx) { $this->modx = $modx; }
    public function addFieldError($key, $message) { $this->errors[$key] = $message; }
    public function hasErrors() { return count($this->errors) > 0; }
    public function getFields() { return array_values($this->errors); }
    public function failure($message) { return array('success' => false, 'message' => $message); }
    public function success() { return array('success' => true); }
}

require dirname(__DIR__) . '/core/components/clientconfig/model/clientconfig/clientconfig.class.php';
require dirname(__DIR__) . '/core/components/clientconfig/controllers/home.class.php';
require dirname(__DIR__) . '/core/components/clientconfig/processors/mgr/settings/save.class.php';

foreach (array('en', 'de') as $language) {
    $modx = new modX($language);
    $service = new ClientConfig($modx);
    $modx->clientconfig = $service;
    $italic = $language === 'de' ? 'Kursiv' : 'Italic';
    same(array('clientconfig:default'), $modx->lexicon->loaded, 'Extra topics are not loaded on frontend service creation');
    foreach (array('', '100% complete', 'website.italic', 'Ordinary label', '[[SomeSnippet]]', '[[++site_name]]', '%unknown', '[[%unknown]]') as $literal) {
        same($literal, $service->translate($literal), 'Plain text, other tags and missing keys remain unchanged');
    }
    same($italic, $service->translate('%website.italic'), 'Short reference in manager language');
    same($italic, $service->translate('[[%website.italic]]'), 'Lexicon tag in manager language');
    same('Label', $service->translate('[[%clientconfig.label]]'), 'Already loaded topic works');
    same('', $service->translate('%website.empty'), 'Empty translation is valid');
    same('0', $service->translate('%website.zero'), 'Zero translation is valid');
    same(array('clientconfig:default', $language . ':website:settings', $language . ':website:extra'), $modx->lexicon->loaded, 'Custom topics load only once in manager language');
    same(array(array('normal', 'Normal'), array('italic', $italic)), $service->getOptionData('%website.normal==normal||[[%website.italic]]==italic'), 'Option values remain stable across languages');
    same(array(array('%website.italic', $italic)), $service->getOptionData('%website.italic'), 'Implicit value remains the original key');
    same(array(array('Plain', 'Plain'), array('0', 'Zero'), array('Empty', 'Empty'), array('value', 'First'), array('', '')), $service->getOptionData('Plain||Zero==0||Empty==||First==value==ignored||'), 'Existing option parsing remains compatible');
    same(array(array('value', $language === 'de' ? 'Text || mit == Zeichen' : 'Text || with == delimiters')), $service->getOptionData('%website.delimiters==value'), 'Delimiters in translations stay inside a single label');

    $group = new TestRecord(array('id' => 1, 'label' => '%website.group', 'description' => '[[%website.group.desc]]'));
    $setting = new cgSetting(array('id' => 1, 'key' => 'font', 'label' => '[[%website.font]]', 'description' => '%website.font.desc', 'xtype' => 'modx-combo', 'value' => 'italic', 'default' => 'normal', 'is_required' => true, 'options' => '%website.normal==normal||%website.italic==italic', 'process_options' => false));
    $dynamic = new cgSetting(array_merge($setting->data, array('id' => 2, 'key' => 'dynamic', 'options' => '[[dynamicOptions]]', 'process_options' => true)));
    $group->items = array($setting, $dynamic);
    $modx->groups = array($group);
    $beforeGroup = $group->toArray();
    $beforeSetting = $setting->toArray();
    $controller = new ClientConfigHomeManagerController($modx);
    $controller->clientconfig = $service;
    $controller->process();
    $tab = $controller->tabs[0];
    same($language === 'de' ? 'Darstellung' : 'Appearance', $tab['label'], 'Group title translated');
    same($language === 'de' ? 'Darstellung bearbeiten' : 'Edit appearance', $tab['description'], 'Group description translated');
    same($language === 'de' ? 'Schrift' : 'Font', $tab['items'][0]['label'], 'Setting label translated');
    same($language === 'de' ? 'Schrift auswählen' : 'Choose a font', $tab['items'][0]['description'], 'Setting description translated');
    same(array(array('normal', 'Normal'), array('italic', $italic)), $tab['items'][0]['optionData'], 'Controller sends translated option rows');
    same(array(array('italic', $italic)), $tab['items'][1]['optionData'], 'Dynamic option source is translated after existing processing');
    same(1, $modx->parser->calls, 'No general tag parsing unless process_options is enabled');
    same($beforeGroup, $group->toArray(), 'Stored group is unchanged');
    same($beforeSetting, $setting->toArray(), 'Stored setting, raw references and options are unchanged');
    same('italic', $tab['items'][0]['value'], 'Current value is untranslated');
    same('normal', $tab['items'][0]['default'], 'Default value is untranslated');

    $modx->config['clientconfig.context_aware'] = true;
    $controller->process(array('context' => 'fr-web'));
    same($tab, $controller->tabs[0], 'Selecting a French website context keeps the manager form language');
    same(1, count($controller->html), 'Context-aware initialization still runs');

    $processor = new cgSettingSaveProcessor($modx);
    // MODX exposes error fields through modError; use the same collected fields.
    $modx->error = $processor;
    $_POST['values'] = json_encode(array('font' => ''));
    same(false, $processor->process()['success'], 'Required field is rejected');
    same(array('font' => ($language === 'de' ? 'Schrift' : 'Font') . ': Required'), $processor->errors, 'Validation uses the displayed label');
    same(false, $setting->saved, 'Validation failure does not persist a value');
    $processor = new cgSettingSaveProcessor($modx);
    $_POST['values'] = json_encode(array('font' => 'normal'));
    same(true, $processor->process()['success'], 'Valid choice can be saved');
    same('normal', $setting->get('value'), 'Saved option value is not its translated label');
    same($beforeSetting['label'], $setting->get('label'), 'Saving a value does not overwrite its lexicon reference');
}

echo "Passed $assertions assertions.\n";
