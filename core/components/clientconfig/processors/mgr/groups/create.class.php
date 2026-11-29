<?php
/**
 * Creates a cgGroup object.
 */
class cgGroupCreateProcessor extends modObjectCreateProcessor {
    public $classKey = 'cgGroup';
    public $languageTopics = array('clientconfig:default');

    /**
     * Make sure the parent is an integer and a valid parent.
     * @return bool
     */
    public function beforeSet() {
        $parent = (int)$this->getProperty('parent');
        $this->setProperty('parent', $parent);

        $error = $this->object->validateParent($parent);
        if ($error !== null) {
            $this->addFieldError('parent', $this->modx->lexicon($error, array('max' => cgGroup::getMaxDepth($this->modx))));
        }

        return parent::beforeSet();
    }

    /**
     * Before saving, we check if the name is filled and/or already exists.
     * @return bool
     */
    public function beforeSave() {
        $name = $this->getProperty('label');

        if (empty($name)) {
            $this->addFieldError('label',$this->modx->lexicon('clientconfig.clientconfigmenu_err_ns_label'));
        } else {
            if ($this->doesAlreadyExist(array('label' => $name))) {
                $this->addFieldError('label',$this->modx->lexicon('clientconfig.clientconfigmenu_err_ae'));
            }
        }

        return parent::beforeSave();
    }
}
return 'cgGroupCreateProcessor';
