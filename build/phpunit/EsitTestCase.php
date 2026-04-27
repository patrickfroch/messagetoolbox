<?php

/**
 * @package     Messagetoolbox
 * @since       14.11.2019 - 10:30
 * @author      Patrick Froch <info@easySolutionsIT.de>
 * @see         http://easySolutionsIT.de
 * @copyright   e@sy Solutions IT 2019
 * @license     LGPL-3.0-or-later
 */

declare(strict_types=1);

namespace Esit\Messagetoolbox;

use Contao\TestCase\ContaoTestCase;

class EsitTestCase extends ContaoTestCase
{


    /**
     * File with data.
     * @var string
     */
    protected $strDataProviderFile = '';


    /**
     * DataProvider
     * @var null
     */
    protected $varDataProvider = null;


    /**
     * setup the environment
     */
    protected function setUp(): void
    {
    }


    /**
     * tear down the environment
     */
    protected function tearDown(): void
    {
    }


    /**
     * Universeller DataProvider
     * @param        $strMethod
     * @param string $ext
     * @return array|mixed
     */
    public function uniDataProvider($strMethod, $ext = 'php')
    {
        $arrMethod  = explode('::', $strMethod);
        $content    = [];

        if (is_array($arrMethod) && count($arrMethod)) {
            $strMethod      = array_pop($arrMethod);
            $backtrace      = debug_backtrace();
            $file           = $backtrace[0]['file'];
            $parts          = explode('/', $file);
            array_pop($parts);
            $path           = implode('/', $parts);
            $providerFile   = "$path/data/$strMethod.$ext";

            try {
                if (is_file($providerFile)) {
                    $content = include($providerFile);
                }
            } catch (\Exception $e) {
                self::logToFile($e->getMessage() . ' - ' . $e->getFile() . ' [' . $e->getLine() . ']');
                return [];
            }
        }

        return (is_array($content) && count($content)) ? $content : [];
    }


    /**
     * Speichert einen Wert in einer Datei.
     * @param $varValue
     * @param string $strFile
     */
    public static function logToFile($varValue, $strFile = '/tmp/phplogfile.txt'): void
    {
        if ($varValue) {
            $strContent = date('d.m.Y H:i:s') . "\n";

            if (is_array($varValue)) {
                $strContent.= var_export($varValue, true) . "\n";
            } else {
                $strContent.= $varValue . "\n\n";
            }

            file_put_contents($strFile, $strContent, FILE_APPEND);
        }
    }
}
