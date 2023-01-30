<?php

namespace app\queries;

/**
 * This is the ActiveQuery class for [[\app\models\Customer]].
 *
 * @see \app\models\Customer
 */

class CustomerQuery extends \app\components\inherits\db\ActiveQuery
{
    /**
     * {@inheritdoc}
     * @return \app\models\Customer[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return \app\models\Customer|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
