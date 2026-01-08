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

abstract class BlockDataAction implements BlockData{

    public const TAG_BLOCK_DATA_ACTION_TYPE = "blockDataActionType"; // TAG_Byte
    protected const TAG_BLOCK_DATA_ACTION_TIMESTAMP = "blockDataTimestamp"; // TAG_Long
    protected const TAG_BLOCK_DATA_ACTOR_IDENTIFIER = "blockDataActorIdentifier"; // TAG_String

    public function __construct(
        private string $block_data_actor_identifier,
        protected int $block_data_action_type,
        protected int $block_data_timestamp
    ){

    }

    /**
     * @return int
     */
    public function getBlockDataActionType(): int {
        return $this->block_data_action_type;
    }

    /**
     * @return string
     */
    public function getBlockDataActorIdentifier(): string {
        return $this->block_data_actor_identifier;
    }

    public static function nbtDeserialize(CompoundTag $nbt): BlockData{
        throw new \BadMethodCallException("This function should be override");
    }

    /**
     * @return int
     */
    public function getBlockDataTimestamp(): int{
        return $this->block_data_timestamp;
    }

    public function nbtSerialize(): CompoundTag{
        return CompoundTag::create()
            ->setString(self::TAG_BLOCK_DATA_ACTOR_IDENTIFIER, $this->block_data_actor_identifier)
            ->setByte(self::TAG_BLOCK_DATA_ACTION_TYPE, $this->block_data_action_type)
            ->setLong(self::TAG_BLOCK_DATA_ACTION_TIMESTAMP, $this->block_data_timestamp);
    }


    /**
     * Returns a string describing the action
     * @return string|array
     */
    abstract public function stringify(): string|array;

}