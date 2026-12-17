<?php

namespace cisco\ci\command;

use cisco\ci\action\BlockDataAction;
use cisco\ci\CoreInspector;
use cisco\ci\inspector\PlayerInspectorEntryHandler;
use cisco\ci\utils\ActionUtils;
use cosmicpe\blockdata\world\BlockDataWorldManager;
use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\lang\Translatable;
use pocketmine\permission\DefaultPermissions;
use pocketmine\player\Player;
use pocketmine\utils\TextFormat;

final class CoreInspectorCommand extends Command {

    private BlockDataWorldManager $block_data_world_manager;
    private PlayerInspectorEntryHandler $player_inspector_entry_handler;

    public function __construct(CoreInspector $coreInspector)  {
        parent::__construct("co", "Core inspector command", "/co");
        $this->setPermission(DefaultPermissions::ROOT_OPERATOR);
        $this->block_data_world_manager = $coreInspector->getBlockDataWorldManager();
        $this->player_inspector_entry_handler = $coreInspector->getPlayersWithInspectorMode();
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args): void {
        if(!$sender instanceof Player) {
            return;
        }

        $inspector = $this->player_inspector_entry_handler;
        $player = $sender->getName();

        if(!isset($args[0])) {
            $entry = $inspector->getEntry($player);
            if($entry === null) {
                $inspector->add($player);
                $sender->sendMessage(TextFormat::AQUA . "Just activated core inspector mode! Use /co i (page) when you select the block.");
            }else {
                $inspector->remove($player);
                $sender->sendMessage(TextFormat::AQUA . "Just removed core inspector mode.");
            }
            return;
        }

        switch (strtolower($args[0])) {
            case "i":
            case "inspector":
                $pos = $inspector->getEntry($player);

                if($pos === null || !$pos->hasBlockSelected()){
                    $sender->sendMessage(TextFormat::AQUA . "No block data selected! Use /co");
                    return;
                }

                $position = ActionUtils::assumeNotNull($pos->getPosition());

                $block_data = $this->block_data_world_manager
                    ->get(ActionUtils::assumeNotNull($position->getWorld()))
                    ->getBlockDataAt($position->x, $position->y, $position->z);

                if(!$block_data instanceof BlockDataAction){
                    $sender->sendMessage(TextFormat::RED . "Error loading block data entry");
                    return;
                }

                $stringed = $block_data->stringify();

                if(!is_array($stringed)){
                    $stringed = [$stringed];
                }

                $page = isset($args[1]) && is_numeric($args[1]) ? (int)$args[1] : 1;
                $total_pages = ceil(count($stringed) / 5);

                if($page < 1 || $page > $total_pages) {
                    $sender->sendMessage(TextFormat::RED . "Invalid page number. There are only " . $total_pages . " pages.");
                    return;
                }

                $chunks = array_chunk($stringed, 5);
                $list = $chunks[$page - 1];

                $message = TextFormat::AQUA . "--- Core Inspector [" . ($page - 1) . "/" . count($chunks) . "] --- \n";

                foreach($list as $item){
                    $message .= TextFormat::AQUA . TextFormat::colorize($item) . "\n";
                }

                $message .= TextFormat::AQUA . "--- Core Inspector [" . ($page - 1) . "/" . count($chunks) . "] --- \n";

                $sender->sendMessage($message);
                break;
            case "purge":
                //TODO: purge chunks & world cache
                break;

            default:
                $sender->sendMessage(TextFormat::RED . "Command not found!");
        }
    }
}