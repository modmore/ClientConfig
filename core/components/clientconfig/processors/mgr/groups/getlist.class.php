<?php
/**
 * Gets a list of cgGroup objects.
 */
class cgGroupGetListProcessor extends modObjectGetListProcessor {
    public $classKey = 'cgGroup';
    public $languageTopics = array('clientconfig:default');
    public $defaultSortField = 'label';
    public $defaultSortDirection = 'ASC';

    /** @var array Label and parent of all groups */
    protected $map = array();

    /**
     * @return bool
     */
    public function beforeQuery() {
        $this->modx->loadClass('cgGroup');
        $this->map = cgGroup::getMap($this->modx);
        return parent::beforeQuery();
    }


    /**
     * @param xPDOQuery $c
     * @return xPDOQuery
     */
    public function prepareQueryBeforeCount(xPDOQuery $c) {
        /* Only list groups that can be used as a parent */
        if ($this->getProperty('parents')) {
            $ids = $this->getPossibleParents((int)$this->getProperty('exclude'));
            $c->where(array(
                'id:IN' => $ids ?: array(0),
            ));
        }
        return $c;
    }

    /**
     * The groups that can be used as the parent of the group with the given id.
     *
     * @param int $id
     * @return int[]
     */
    protected function getPossibleParents($id) {
        $maxDepth = cgGroup::getMaxDepth($this->modx);
        $current = isset($this->map[$id]) ? $this->map[$id]['parent'] : 0;

        $ids = array();
        foreach (array_keys($this->map) as $parentId) {
            // The current parent is always listed, even if it exceeds a lowered maximum depth
            if ($parentId === $current || cgGroup::checkParent($this->map, $id, $parentId, $maxDepth) === null) {
                $ids[] = $parentId;
            }
        }
        return $ids;
    }

    /**
     * Sort the possible parents by their path, below the empty option.
     * @param array $list
     * @return array
     */
    public function afterIteration(array $list) {
        if ($this->getProperty('parents')) {
            usort($list, function ($a, $b) {
                if (!$a['id'] || !$b['id']) {
                    return $a['id'] ? 1 : -1;
                }
                return strnatcasecmp($a['path'], $b['path']);
            });
        }
        return $list;
    }

    /**
     * Add an empty option to the list of possible parents.
     * @param array $list
     * @return array
     */
    public function beforeIteration(array $list) {
        if ($this->getProperty('parents')) {
            $list[] = array(
                'id' => 0,
                'label' => $this->modx->lexicon('clientconfig.no_parent'),
                'path' => $this->modx->lexicon('clientconfig.no_parent'),
            );
        }
        return $list;
    }

    /**
     * Transform the xPDOObject derivative to an array;
     * @param xPDOObject $object
     * @return array
     */
    public function prepareRow(xPDOObject $object) {
        $row = $object->toArray('', false, true);
        $row['parent_label'] = cgGroup::getPath($this->map, $row['parent']);
        $row['path'] = cgGroup::getPath($this->map, $row['id']);
        $row['settings_count'] = $this->modx->getCount('cgSetting', array('group' => $row['id']));
        return $row;
    }
}
return 'cgGroupGetListProcessor';
