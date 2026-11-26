<?php
namespace Redgecko\Magnalister\Console;

use Magento\Framework\ObjectManagerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class Afterupdate extends Command
{
    private $objectManager;

    /**
     * @method __construct
     * @param ObjectManagerInterface $objectManager
     */
    public function __construct(
        ObjectManagerInterface $objectManager
    ) {
        $this->objectManager = $objectManager;
        parent::__construct();
    }

    protected function configure()
    {
        $this->setName('magnalister:afterupdate');
        $this->setDescription('Update configuration of magnalister database tables');

        parent::configure();
    }

    /**
     * The return type is mandatory as of symfony/console 7 (Magento 2.4.9,
     * Mage-OS 3.x): there the parent method Command::execute() declares `: int`.
     * An overriding method without a return type violates LSP and raises a
     * fatal error while the class is loaded -- `setup:upgrade` aborts and the
     * plugin cannot be installed.
     *
     * Backward compatible: up to symfony/console 6.4 (Magento <= 2.4.8) the
     * parent method has no return type, and PHP allows a child method to add
     * one.
     *
     * Deliberately raw 0/1 instead of Command::SUCCESS/Command::FAILURE -- those
     * constants only exist from symfony/console 5.1 onwards, and Magento 2.3.x
     * ships 4.4.
     *
     * @param InputInterface $input
     * @param OutputInterface $output
     * @return int
     */
    protected function execute(InputInterface $input, OutputInterface $output): int {
        try {
            $output->writeln('<info>' . 'Working on it ...' . '</info>');
            $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
            $connection = $objectManager->get('\Magento\Framework\App\ResourceConnection');

            //$orderState = $connection->getConnection(ResourceConnection::DEFAULT_CONNECTION)->fetchRow('SELECT state FROM `'.$tblSalesOrder.'` WHERE status="'.$orderStatus.'"');

            $connection->getConnection()->delete('magnalister_config', 'mkey =' . "'after-update'");
            $output->writeln('<info>' . 'please open magnalister page in Shop Admin to finish updating process.' . '</info>');
        } catch (\Exception $e) {
            $output->writeln('<error>' . $e->getMessage() . '</error>');

            return 1;
        }

        return 0;
    }
}
