<?php
class cgGroup extends xPDOSimpleObject {
    /**
     * The maximum number of group levels, 0 means no limit.
     *
     * @param xPDO $xpdo
     * @return int
     */
    public static function getMaxDepth($xpdo) {
        $maxDepth = $xpdo->getOption('clientconfig.max_depth', null, 2);

        return (is_numeric($maxDepth) && $maxDepth >= 0) ? (int)$maxDepth : 2;
    }

    /**
     * Label and parent of all groups, keyed by id.
     *
     * @param xPDO $xpdo
     * @return array
     */
    public static function getMap($xpdo) {
        $map = array();
        foreach ($xpdo->getIterator('cgGroup') as $group) {
            $map[(int)$group->get('id')] = array(
                'label' => $group->get('label'),
                'parent' => (int)$group->get('parent'),
            );
        }

        return $map;
    }

    /**
     * The ids of the existing ancestors of a group, starting with the direct parent. Stops at loops.
     *
     * @param array $map
     * @param int $id
     * @return int[]
     */
    public static function getAncestors(array $map, $id) {
        $ancestors = array();
        $current = (int)$id;
        while (isset($map[$current])) {
            $current = $map[$current]['parent'];
            if (!isset($map[$current]) || $current === (int)$id || in_array($current, $ancestors, true)) {
                break;
            }
            $ancestors[] = $current;
        }

        return $ancestors;
    }

    /**
     * Whether the group is part of a loop, i.e. it is its own ancestor.
     *
     * @param array $map
     * @param int $id
     * @return bool
     */
    public static function isInLoop(array $map, $id) {
        $ancestors = self::getAncestors($map, $id);
        $last = $ancestors ? end($ancestors) : (int)$id;

        return isset($map[$last]) && $map[$last]['parent'] === (int)$id;
    }

    /**
     * The labels of the group and its ancestors, like "A / B / C".
     *
     * @param array $map
     * @param int $id
     * @return string
     */
    public static function getPath(array $map, $id) {
        if (!isset($map[(int)$id])) {
            return '';
        }
        $labels = array();
        foreach (array_reverse(self::getAncestors($map, $id)) as $ancestor) {
            $labels[] = $map[$ancestor]['label'];
        }
        $labels[] = $map[(int)$id]['label'];

        return implode(' / ', $labels);
    }

    /**
     * The number of levels of a group including its subgroups.
     *
     * @param array $map
     * @param int $id
     * @return int
     */
    public static function getHeight(array $map, $id) {
        $height = 1;
        foreach (array_keys($map) as $other) {
            $position = array_search((int)$id, self::getAncestors($map, $other), true);
            if ($position !== false) {
                $height = max($height, $position + 2);
            }
        }

        return $height;
    }

    /**
     * Check if a group can be used as the parent of the group with the given id.
     *
     * @param array $map
     * @param int $id The id of the group, 0 for a new group.
     * @param int $parentId
     * @param int $maxDepth
     * @return string|null The lexicon key of the error or null if the parent is valid.
     */
    public static function checkParent(array $map, $id, $parentId, $maxDepth) {
        $id = (int)$id;
        $parentId = (int)$parentId;
        if ($parentId === 0) {
            return null;
        }
        if ($id > 0 && $parentId === $id) {
            return 'clientconfig.error.parent_self';
        }
        if (!isset($map[$parentId])) {
            return 'clientconfig.error.parent_not_found';
        }

        $ancestors = self::getAncestors($map, $parentId);
        if ($id > 0 && in_array($id, $ancestors, true)) {
            return 'clientconfig.error.parent_is_descendant';
        }

        // Level of the parent plus the levels of this group and its subgroups
        $height = $id > 0 ? self::getHeight($map, $id) : 1;
        if ($maxDepth > 0 && count($ancestors) + 1 + $height > $maxDepth) {
            return 'clientconfig.error.max_depth';
        }

        return null;
    }

    /**
     * Check if a group can be used as the parent of this group.
     *
     * @param int $parentId
     * @return string|null The lexicon key of the error or null if the parent is valid.
     */
    public function validateParent($parentId) {
        return self::checkParent(self::getMap($this->xpdo), $this->get('id'), $parentId, self::getMaxDepth($this->xpdo));
    }
}
