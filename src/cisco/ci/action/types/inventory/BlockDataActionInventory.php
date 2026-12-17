<?php

namespace cisco\ci\action\types\inventory;

use cisco\ci\action\BlockDataAction;
use pocketmine\item\Item;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\utils\AssumptionFailedError;
use pocketmine\utils\Utils;

abstract class BlockDataActionInventory extends BlockDataAction {

    protected const TAG_ITEM = "item"; // TAG_Compound
    protected const TAG_ITEM_COUNT = "item_count"; //TAG_Int

    /**
     * @param string $block_data_actor_identifier
     * @param int $block_data_action_type
     * @param int $block_data_timestamp
     * @param Item $item
     * @param int $item_count
     */
    public function __construct(
        string $block_data_actor_identifier,
        int $block_data_action_type,
        int $block_data_timestamp,
        protected Item $item,
        protected int $item_count
    ){
        parent::__construct(
            $block_data_actor_identifier,
            $block_data_action_type,
            $block_data_timestamp
        );
        $item->setCount(1);
    }

    /**
     * @return Item
     */
    public function getItem(): Item {
        return $this->item;
    }

    /**
     * @return int
     */
    public function getItemCount(): int {
        return $this->item_count;
    }

    public function nbtSerialize(): CompoundTag{
        $nbt = parent::nbtSerialize()
            ->setInt(self::TAG_ITEM_COUNT, $this->item_count);

        $item = $this->item;
        !$item->isNull() || throw new AssumptionFailedError("Item must not be air when encoding");
        return $nbt->setTag(self::TAG_ITEM, $item->nbtSerialize());
    }

}