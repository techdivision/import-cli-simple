<?php

/**
 * bootstrap.php
 *
 * PHP version 5
 *
 * @author    Tim Wagner <t.wagner@techdivision.com>
 * @copyright 2016 TechDivision GmbH <info@techdivision.com>
 * @license   https://opensource.org/licenses/MIT
 * @link      https://github.com/techdivision/import-cli-simple
 * @link      http://www.techdivision.com
 */

// import the used classes
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use TechDivision\Import\DependencyInjection\Loader\XmlFileLoader;
use TechDivision\Import\Cli\Utils\DependencyInjectionKeys;

// initialize the DI container and set the vendor directory
$container = new ContainerBuilder();
$container->setParameter(DependencyInjectionKeys::CONFIGURATION_VENDOR_DIR, $vendorDir);
$container->setParameter(DependencyInjectionKeys::CONFIGURATION_BASE_DIR, dirname(__FILE__));

// initialize the default loader and load the DI configuration for the this library
$defaultLoader = new XmlFileLoader($container, new FileLocator($vendorDir));
$defaultLoader->load(implode(DIRECTORY_SEPARATOR, array($vendorDir,'techdivision', 'import-cli', 'symfony', 'Resources', 'config', 'services.xml')));

// initialize and run the application
$statusCode = $container->get(DependencyInjectionKeys::APPLICATION)
                        ->run(
                            $container->get(DependencyInjectionKeys::INPUT),
                            $container->get(DependencyInjectionKeys::OUTPUT)
                        );

// stop and render the status code
exit($statusCode);
