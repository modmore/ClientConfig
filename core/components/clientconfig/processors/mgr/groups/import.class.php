<?php
require_once dirname(dirname(__FILE__)) . '/import.class.php';
/**
 * Class cgGroupImportProcessor
 */
class cgGroupImportProcessor extends ClientConfigImportProcessor
{
    public $classKey = 'cgGroup';

    /**
     * Point the parent references to the (possibly new) ids and enforce the maximum depth.
     *
     * @param array $imported
     */
    public function afterImport(array $imported)
    {
        // In insert mode all groups get a new id, so the parent has to be translated
        if ($this->mode === 'insert') {
            foreach ($imported as $item) {
                $parent = isset($item['row']['parent']) ? (int)$item['row']['parent'] : 0;
                $parent = isset($imported[$parent]) ? (int)$imported[$parent]['object']->get('id') : 0;
                $item['object']->set('parent', $parent);
                $item['object']->save();
            }
        }

        // Move groups with a missing parent or within a loop to the top level
        $this->modx->loadClass('cgGroup');
        $map = cgGroup::getMap($this->modx);
        $broken = array();
        foreach ($map as $id => $group) {
            if ($group['parent'] !== 0 && (!isset($map[$group['parent']]) || cgGroup::isInLoop($map, $id))) {
                $broken[] = $id;
            }
        }
        foreach ($broken as $id) {
            $this->moveToTop($id);
            $map[$id]['parent'] = 0;
        }

        // Move imported groups below the maximum depth to the top level, starting with the highest level
        $maxDepth = cgGroup::getMaxDepth($this->modx);
        if ($maxDepth === 0) {
            return;
        }
        $levels = array();
        foreach ($imported as $item) {
            $id = (int)$item['object']->get('id');
            $levels[$id] = count(cgGroup::getAncestors($map, $id));
        }
        asort($levels);
        foreach (array_keys($levels) as $id) {
            // The ancestors may have been moved before, so the level is determined again
            if (count(cgGroup::getAncestors($map, $id)) >= $maxDepth) {
                $this->moveToTop($id);
                $map[$id]['parent'] = 0;
            }
        }
    }

    /**
     * @param int $id
     */
    protected function moveToTop($id)
    {
        $group = $this->modx->getObject('cgGroup', $id);
        $group->set('parent', 0);
        $group->save();
    }
}

return 'cgGroupImportProcessor';
