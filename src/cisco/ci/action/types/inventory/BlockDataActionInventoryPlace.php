<?php

namespace cisco\ci\action\types\inventory;

use cisco\ci\action\BlockDataActionType;
use cisco\ci\utils\ActionUtils;
use cosmicpe\blockdata\BlockData;
use pocketmine\item\Item;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\utils\AssumptionFailedError;

class BlockDataActionInventoryPlace extends BlockDataActionInventory {

    public function __construct(string $block_data_actor_identifier, int $block_data_timestamp, Item $item, int $item_count)  {
        parent::__construct($block_data_actor_identifier, BlockDataActionType::ACTION_PLACE_ITEMS, $block_data_timestamp, $item, $item_count);
    }

    public static function nbtDeserialize(CompoundTag $nbt): BlockData {
        $identifier = $nbt->getString(self::TAG_BLOCK_DATA_ACTOR_IDENTIFIER);
        $timestamp = $nbt->getLong(self::TAG_BLOCK_DATA_ACTION_TIMESTAMP);
        $item_count = $nbt->getInt(self::TAG_ITEM_COUNT);
        $item_tag = $nbt->getCompoundTag(self::TAG_ITEM); // it already throws on it
        $item = Item::nbtDeserialize($item_tag);
        !$item->isNull() || throw new AssumptionFailedError("item decode has became air (WTF)");
        return new BlockDataActionInventoryPlace($identifier, $timestamp, $item, $item_count);
    }

    public function stringify(): string {
        return "&r&8" . ActionUtils::formatTimestamp($this->block_data_timestamp) . " ago &f - &3 {$this->getBlockDataActorIdentifier()}&f added &3#$this->item_count ($this->item)";
    }
}