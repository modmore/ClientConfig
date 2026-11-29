<?php
class cgGroupRemoveProcessor extends modObjectRemoveProcessor {
    public $classKey = 'cgGroup';
    public $objectType = 'cgGroup';
    
    public function beforeRemove() {
        $settings = $this->modx->getCollection('cgSetting',array('group' => $this->object->get('id')));
        foreach ($settings as $setting) {
            /* @var cgSetting $setting */
            $setting->set('group',0);
            $setting->save();
        }
        // Move child groups up to the parent of the removed group
        $children = $this->modx->getCollection('cgGroup', array('parent' => $this->object->get('id')));
        foreach ($children as $child) {
            /* @var cgGroup $child */
            $child->set('parent', $this->object->get('parent'));
            $child->save();
        }
        return parent::beforeRemove();
    }
}
return 'cgGroupRemoveProcessor';
