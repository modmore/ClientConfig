<?php
/**
 * Updates a cgGroup object
 */
class cgGroupUpdateProcessor extends modObjectUpdateProcessor {
    public $classKey = 'cgGroup';
    public $languageTopics = array('clientconfig:default');
    public $objectType = 'clientconfig.clientconfigmenu';

    /**
     * Validate the parent, if it is part of the request.
     * @return bool
     */
    public function beforeSet() {
        if ($this->getProperty('parent') !== null) {
            $parent = (int)$this->getProperty('parent');
            $this->setProperty('parent', $parent);

            // Only check a changed parent, so existing groups stay editable after lowering the maximum depth
            if ($parent !== (int)$this->object->get('parent')) {
                $error = $this->object->validateParent($parent);
                if ($error !== null) {
                    $this->addFieldError('parent', $this->modx->lexicon($error, array('max' => cgGroup::getMaxDepth($this->modx))));
                }
            }
        }

        return parent::beforeSet();
    }

    /**
     * Validate stuff before save.
     * @return bool
     */
    public function beforeSave() {
        return parent::beforeSave();
    }
}
return 'cgGroupUpdateProcessor';
