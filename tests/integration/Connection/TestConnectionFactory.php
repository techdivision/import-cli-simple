<?php

/**
 * TechDivision\Import\Cli\Simple\Connection\TestConnectionFactory
 *
 * PHP version 5
 *
 * @author    Tim Wagner <t.wagner@techdivision.com>
 * @copyright 2016 TechDivision GmbH <info@techdivision.com>
 * @license   https://opensource.org/licenses/MIT
 * @link      https://github.com/techdivision/import-cli-simple
 * @link      http://www.techdivision.com
 */

namespace TechDivision\Import\Cli\Simple\Connection;

use TechDivision\Import\Configuration\ConfigurationInterface;

/**
 * The test connection factory implementation.
 *
 * @author    Tim Wagner <t.wagner@techdivision.com>
 * @copyright 2016 TechDivision GmbH <info@techdivision.com>
 * @license   https://opensource.org/licenses/MIT
 * @link      https://github.com/techdivision/import-cli-simple
 * @link      http://www.techdivision.com
 */
class TestConnectionFactory
{

    /**
     * Create's and return's the connection to use.
     *
     * @param \TechDivision\Import\Configuration\ConfigurationInterface $configuration The configuration with the data to create the connection with
     *
     * @return \TechDivision\Import\Cli\Simple\Connection\PDOConnectionWrapper The initialized connection
     */
    public static function createConnection(ConfigurationInterface $configuration)
    {

        // initialize the PDO connection
        $dsn = $configuration->getDatabase()->getDsn();
        $username = $configuration->getDatabase()->getUsername();
        $password = $configuration->getDatabase()->getPassword();
        $connection = new \PDO($dsn, $username, $password);
        $connection->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);

        // reurn the wrapped PDO connection
        return new PDOConnectionWrapper($connection);
    }
}
