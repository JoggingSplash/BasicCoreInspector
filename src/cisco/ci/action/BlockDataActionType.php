<?php

namespace cisco\ci\action;


use cisco\ci\action\types\BlockDataActionBatch;
use cisco\ci\action\types\BlockDataActionBreak;
use cisco\ci\action\types\BlockDataActionOpenDoor;
use cisco\ci\action\types\BlockDataActionPlace;
use cisco\ci\action\types\inventory\BlockDataActionInventoryPlace;
use cisco\ci\action\types\inventory\BlockDataActionInventoryTake;
use cosmicpe\blockdata\BlockData;
use pocketmine\nbt\tag\CompoundTag;

final class BlockDataActionType {

    private function __construct(){

    }

    public const ACTION_BATCH = 0; // multiple actions
    public const ACTION_PLACE = 1; // blocks
    public const ACTION_BREAK = 2;  // blocks
    public const ACTION_REMOVE_ITEMS = 3; // inventory
    public const ACTION_PLACE_ITEMS = 4; // inventory
    public const ACTION_OPEN_BLOCK = 5; // when opening fence door, trapdoor either door


    /**
     * Match the nbt with his identifier to give a BlockData entry
     * @param CompoundTag $nbt
     * @return BlockDataAction
     */
    static public function match(CompoundTag $nbt): BlockData    {
        $id = $nbt->getByte(BlockDataAction::TAG_BLOCK_DATA_ACTION_TYPE);
        return match ($id) {
            BlockDataActionType::ACTION_BREAK => BlockDataActionBreak::nbtDeserialize($nbt),
            BlockDataActionType::ACTION_BATCH => BlockDataActionBatch::nbtDeserialize($nbt),
            BlockDataActionType::ACTION_PLACE => BlockDataActionPlace::nbtDeserialize($nbt),
            BlockDataActionType::ACTION_PLACE_ITEMS  => BlockDataActionInventoryPlace::nbtDeserialize($nbt),
            BlockDataActionType::ACTION_REMOVE_ITEMS => BlockDataActionInventoryTake::nbtDeserialize($nbt),
            BlockDataActionType::ACTION_OPEN_BLOCK => BlockDataActionOpenDoor::nbtDeserialize($nbt),
            default => throw new \InvalidArgumentException("Unable to match nbt <$id> id")
        };
    }
}
