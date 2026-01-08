<?php

namespace cisco\ci;

use cisco\ci\action\types\BlockDataActionBatch;
use cisco\ci\action\types\BlockDataActionBreak;
use cisco\ci\action\types\BlockDataActionOpenDoor;
use cisco\ci\action\types\BlockDataActionPlace;
use cisco\ci\action\types\inventory\BlockDataActionInventoryPlace;
use cisco\ci\action\types\inventory\BlockDataActionInventoryTake;
use cisco\ci\command\CoreInspectorCommand;
use cisco\ci\handler\CoreInspectorListener;
use cisco\ci\inspector\PlayerInspectorEntryHandler;
use cosmicpe\blockdata\BlockDataFactory;
use cosmicpe\blockdata\world\BlockDataWorldManager;
use pocketmine\plugin\PluginBase;

final class CoreInspector extends PluginBase {

    public const TAG_CORE_INSPECTOR = 'core-inspector';

    private BlockDataWorldManager $block_data_world_manager;
    private PlayerInspectorEntryHandler $players_with_inspector_mode;

    protected function onEnable(): void {
        $this->block_data_world_manager  = BlockDataWorldManager::create($this);

        foreach ([
            BlockDataActionPlace::class,
            BlockDataActionBreak::class,
            BlockDataActionInventoryPlace::class,
            BlockDataActionInventoryTake::class,
            BlockDataActionBatch::class,
            BlockDataActionOpenDoor::class,
                 ] as $class){
            BlockDataFactory::register(self::TAG_CORE_INSPECTOR ,$class);
        }

        $this->players_with_inspector_mode = new PlayerInspectorEntryHandler();

        $this->getServer()->getPluginManager()->registerEvents(new CoreInspectorListener($this), $this);

        $this->getServer()->getCommandMap()->register("coi", new CoreInspectorCommand($this));
    }

    /**
     * @return BlockDataWorldManager
     */
    public function getBlockDataWorldManager(): BlockDataWorldManager {
        return $this->block_data_world_manager;
    }

    /**
     * @return PlayerInspectorEntryHandler
     */
    public function getPlayersWithInspectorMode(): PlayerInspectorEntryHandler {
        return $this->players_with_inspector_mode;
    }

}