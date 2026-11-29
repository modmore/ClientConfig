<?php

/**
 * Class ClientConfigImportProcessor
 */
abstract class ClientConfigImportProcessor extends modProcessor
{
    public $classKey;
    public $mode = 'insert';

    public function initialize() {
        $mode = $this->getProperty('mode');
        if (in_array($mode, array('insert', 'overwrite', 'replace'))) {
            $this->mode = $mode;
        }
        return parent::initialize();
    }

    /**
     * Fetches the data, generates XML and tells the browser to download it.
     *
     * @return mixed
     */
    public function process()
    {
        $file = $_FILES['file'];
        $xml = false;
        if (!empty($file['tmp_name']) && file_exists($file['tmp_name'])) {
            $xml = simplexml_load_file($file['tmp_name'], 'SimpleXMLElement', LIBXML_NOCDATA);
        }

        if (!$xml) {
            return $this->failure($this->modx->lexicon('clientconfig.error.xml_not_loaded'));
        }

        // Make sure this is a clientconfig export
        $package = (string) $xml->attributes()->{'package'};
        if ($package != 'clientconfig') {
            return $this->failure($this->modx->lexicon('clientconfig.error.not_an_export'));
        }

        $data = array();
        foreach ($xml->{$this->classKey} as $object) {
            // Turn $object into an array
            $a = array();
            foreach ($object as $key => $value) {
                $a[(string)$key] = (string)$value;
            }
            $data[] = $a;
        }

        if ($this->mode == 'replace') {
            $this->modx->removeCollection($this->classKey, array());
        }

        // Maps the ids in the file to the imported objects
        $imported = array();
        foreach ($data as $row) {
            $originalId = array_key_exists('id', $row) ? (int)$row['id'] : 0;
            /** @var xPDOObject $importedObject */
            $importedObject = false;
            switch ($this->mode) {
                case 'overwrite':
                    $importedObject = $this->modx->getObject($this->classKey, $row['id']);
                    break;

                case 'insert':
                    unset($row['id']);
                    break;
            }

            if (!$importedObject) {
                $importedObject = $this->modx->newObject($this->classKey);
            }

            $importedObject->fromArray($row, '', true);
            if (!$importedObject->save()) {
                return $this->failure($this->modx->lexicon('clientconfig.error.importing_row') . print_r($row, true));
            }
            $imported[$originalId] = array('object' => $importedObject, 'row' => $row);
        }

        $this->afterImport($imported);


        return $this->success();
    }

    /**
     * Hook to process the imported objects after all of them have been saved.
     *
     * @param array $imported Array of ['object' => xPDOObject, 'row' => array], keyed by the id in the file.
     */
    public function afterImport(array $imported)
    {
    }
}
