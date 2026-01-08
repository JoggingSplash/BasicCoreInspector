<?php

namespace cisco\ci\action\types;

use cisco\ci\action\BlockDataAction;
use cisco\ci\action\BlockDataActionType;
use cisco\ci\utils\ActionUtils;
use cosmicpe\blockdata\BlockData;
use pocketmine\nbt\tag\CompoundTag;

class BlockDataActionBreak extends BlockDataAction {

    private const TAG_BLOCK_NAME = "blockName";

    public function __construct(string $block_data_actor_identifier, int $block_data_timestamp, private string $block_name) {
        parent::__construct($block_data_actor_identifier, BlockDataActionType::ACTION_BREAK, $block_data_timestamp);
    }

    public static function nbtDeserialize(CompoundTag $nbt): BlockData{
        $identifier = $nbt->getString(self::TAG_BLOCK_DATA_ACTOR_IDENTIFIER);
        $timestamp = $nbt->getLong(self::TAG_BLOCK_DATA_ACTION_TIMESTAMP);
        $block_name = $nbt->getString(self::TAG_BLOCK_NAME);
        return new BlockDataActionBreak($identifier, $timestamp, $block_name);
    }

    public function nbtSerialize(): CompoundTag{
        return parent::nbtSerialize()
            ->setString(self::TAG_BLOCK_NAME, $this->block_name);
    }


    /**
     * @return string
     */
    public function stringify(): string{
        return "&r&8" . ActionUtils::formatTimestamp($this->block_data_timestamp) . " ago &f - &3 {$this->getBlockDataActorIdentifier()}&f removed &3#1 ($this->block_name)";
    }
}