<?php

namespace cisco\ci\action\types;

use cisco\ci\action\BlockDataAction;
use cisco\ci\action\BlockDataActionType;
use cisco\ci\utils\ActionUtils;
use cosmicpe\blockdata\BlockData;
use pocketmine\nbt\tag\CompoundTag;

class BlockDataActionOpenDoor extends BlockDataAction {

    private const TAG_BLOCK_OPEN = "block_open"; //TAG_Byte

    public function __construct(string $block_data_actor_identifier, int $block_data_timestamp, protected bool $opened) {
        parent::__construct($block_data_actor_identifier, BlockDataActionType::ACTION_OPEN_BLOCK, $block_data_timestamp);
    }

    public function nbtSerialize(): CompoundTag{
        return parent::nbtSerialize()
            ->setByte(self::TAG_BLOCK_OPEN, $this->opened ? 1 : 0);
    }

    public static function nbtDeserialize(CompoundTag $nbt): BlockData{
        $identifier = $nbt->getString(self::TAG_BLOCK_DATA_ACTOR_IDENTIFIER);
        $timestamp = $nbt->getLong(self::TAG_BLOCK_DATA_ACTION_TIMESTAMP);
        $opened = $nbt->getByte(self::TAG_BLOCK_OPEN, 0) === 1;
        return new BlockDataActionOpenDoor($identifier, $timestamp, $opened);
    }

    public function stringify(): string {
        return "&r&8" . ActionUtils::formatTimestamp($this->block_data_timestamp) . " ago &f - &3 {$this->getBlockDataActorIdentifier()}&f " . ($this->opened ? "opened" : "closed") . " &3 (Door)";
    }
}