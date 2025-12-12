<?php

namespace GeorgiaNationalBank;

/**
 *
 * @author Niko Peikrishvili
 */
class GeorgiaNationalBank
{

    /**
     * 
     * @return \source 
     * @throws Exception
     */
    /**
     * 
     * @return \GeorgiaNationalBank\source - აბრუნებს მონაცემთა წყაროს
     * @throws \Exception  - თუ ვერცერთ წყაროსთან მიერთება ვერ მოხერხდა
     */
    public static function getDataSource($preferedSource = false)
    {
        if($preferedSource)
        {
            self::checkClass($preferedSource);
            return new $preferedSource();
        }
        $lastException = null;
        foreach (\GeorgiaNationalBank\config\Sources::getAllSources() as $source)
        {
            try
            {
                self::checkClass($source);
                return new $source();

            } catch (\Exception $ex)
            {
                $lastException = $ex;
                continue;
            }
        }
        if ($lastException !== null)
        {
            throw new \Exception($lastException->getMessage(), $lastException->getCode());
        }
        throw new \Exception("No data source available", -102);
    }

    private static function checkClass($className)
    {
        if (!class_exists($className))
        {
            throw new \Exception("Class " . $className . " does not exist", -100);
        }
        if(!in_array('\GeorgiaNationalBank\sources\BaseSource', class_parents($className)))
        {
            throw new \Exception("Class " . $className . " does not extend \\GeorgiaNationalBank\\sources\\BaseSource", -101);
        }
    }

}
