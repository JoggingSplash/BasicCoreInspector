<?php

namespace cisco\ci\handler;

use cisco\ci\action\BlockDataAction;
use cisco\ci\action\types\BlockDataActionBatch;
use cisco\ci\action\types\BlockDataActionBreak;
use cisco\ci\action\types\BlockDataActionOpenDoor;
use cisco\ci\action\types\BlockDataActionPlace;
use cisco\ci\action\types\inventory\BlockDataActionInventoryPlace;
use cisco\ci\action\types\inventory\BlockDataActionInventoryTake;
use cisco\ci\CoreInspector;
use cisco\ci\inspector\PlayerInspectorEntryHandler;
use cisco\ci\utils\ActionUtils;
use cosmicpe\blockdata\world\BlockDataWorldManager;
use pocketmine\block\Door;
use pocketmine\block\FenceGate;
use pocketmine\block\inventory\BlockInventory;
use pocketmine\block\Trapdoor;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\block\BlockPlaceEvent;
use pocketmine\event\inventory\InventoryTransactionEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\event\player\PlayerQuitEvent;
use pocketmine\inventory\transaction\action\SlotChangeAction;
use pocketmine\item\ItemTypeIds;
use pocketmine\utils\TextFormat;
use pocketmine\utils\Utils;

final class CoreInspectorListener implements Listener {
    private BlockDataWorldManager $block_data_world_manager;
    private PlayerInspectorEntryHandler $players_with_inspector_mode;

    public function __construct(
        CoreInspector $coreInspector
    ){
        $this->block_data_world_manager = $coreInspector->getBlockDataWorldManager();
        $this->players_with_inspector_mode = $coreInspector->getPlayersWithInspectorMode();
    }


    /**
     * @param PlayerInteractEvent $event
     * @return void
     * @priority HIGHEST
     */
    public function handleInteract(PlayerInteractEvent $event): void {
        $player = $event->getPlayer();
        $block = $event->getBlock();
        $pos = $block->getPosition();

        if($event->getAction() === PlayerInteractEvent::RIGHT_CLICK_BLOCK && $event->getItem()->getTypeId() === ItemTypeIds::STICK && $this->players_with_inspector_mode->exist($player->getName())) {
            $block_data = $this->block_data_world_manager->get($pos->getWorld())->getBlockDataAt($pos->x, $pos->y, $pos->z);
            $event->cancel();

            if(!$block_data instanceof BlockDataAction) {
                $player->sendMessage(TextFormat::RED . "This block has no history.");
                return;
            }

            $this->players_with_inspector_mode->position($player->getName(), $pos);
            $player->sendMessage(TextFormat::AQUA . "Selected block at $pos.");

            return;
        }

        if($event->isCancelled()){
            return;
        }

        if($block instanceof Door || $block instanceof Trapdoor || $block instanceof FenceGate){
            Utils::assumeNotFalse(method_exists($block, "isOpen"), "API Changes");

            $block_data_world = $this->block_data_world_manager->get($pos->getWorld());
            $block_data = $block_data_world->getBlockDataAt($pos->x, $pos->y, $pos->z);

            $action = ActionUtils::wrapAction(new BlockDataActionOpenDoor(
                $player->getName(),
                time(),
                $block->isOpen()
            ), $block_data);

            $block_data_world->setBlockDataAt($pos->x, $pos->y, $pos->z, $action);
        }
    }

    /**
     * @param BlockBreakEvent $event
     * @return void
     */
    public function handleBlockBreakEvent(BlockBreakEvent $event): void {
        $player = $event->getPlayer()->getName();
        $block = $event->getBlock();
        $position = $block->getPosition();
        $block_data_world = $this->block_data_world_manager->get($position->getWorld());
        $block_data = $block_data_world->getBlockDataAt($position->x, $position->y, $position->z);

        $action = ActionUtils::wrapAction(new BlockDataActionBreak(
            $player,
            time(),
            $block->getName()
        ), $block_data);
        $block_data_world->setBlockDataAt($position->x, $position->y, $position->z, $action);
    }

    /**
     * @param BlockPlaceEvent $event
     * @return void
     */
    public function handleBlockPlaceEvent(BlockPlaceEvent $event): void {
        $player = $event->getPlayer()->getName();

        foreach($event->getTransaction()->getBlocks() as [$x, $y, $z, $block]){
            $position = $block->getPosition();
            $block_data_world = $this->block_data_world_manager->get($position->getWorld());
            $block_data = $block_data_world->getBlockDataAt($x, $y, $z);

            $action = ActionUtils::wrapAction(new BlockDataActionPlace(
                $player,
                time(),
                $block->getName()
            ), $block_data);

            $block_data_world->setBlockDataAt($x, $y, $z, $action);
        }
    }

    /**
     * @param InventoryTransactionEvent $event
     * @return void
     */
    public function handleInventoryTransaction(InventoryTransactionEvent $event): void {
        $transaction = $event->getTransaction();
        $player = $transaction->getSource()->getName();

        foreach($transaction->getActions() as $action){
            // No valid.
            if(!$action instanceof SlotChangeAction){
                continue;
            }

            $inventory = $action->getInventory();

            // No valid.
            if(!$inventory instanceof BlockInventory){
                continue;
            }

            $position = $inventory->getHolder();
            $block_data_world = $this->block_data_world_manager->get($position->getWorld());
            $block_data = $block_data_world->getBlockDataAt($position->x, $position->y, $position->z);

            $old = $action->getSourceItem();
            $new = $action->getTargetItem();

            if($old->isNull() && !$new->isNull()){
                // Place
                $data_action = new BlockDataActionInventoryPlace(
                    $player,
                    time(),
                    $new,
                    $new->getCount()
                );
            } elseif(!$old->isNull() && $new->isNull()){
                // Take
                $data_action = new BlockDataActionInventoryTake(
                    $player,
                    time(),
                    $old,
                    $old->getCount()
                );
            } else {
                // Wtf this can be?
                continue;
            }

            $data_action = ActionUtils::wrapAction($data_action, $block_data);
            $block_data_world->setBlockDataAt($position->x, $position->y, $position->z, $data_action);
        }
    }

    /**
     * @param PlayerQuitEvent $event
     * @return void
     */
    public function handleQuit(PlayerQuitEvent $event): void    {
        $this->players_with_inspector_mode->remove($event->getPlayer()->getName());
    }
}