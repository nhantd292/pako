<?php

namespace Admin\Model;

use Zend\Db\Sql\Select;
use Zend\Db\Sql\Where;

class ProductsTable extends DefaultTable
{

    public function countItem($arrParam = null, $options = null)
    {
        if ($options['task'] == 'list-item') {
            $result = $this->tableGateway->select(function (Select $select) use ($arrParam, $options) {
                $ssFilter = $arrParam['ssFilter'];

                if (isset($ssFilter['filter_status']) && $ssFilter['filter_status'] != '') {
                    $select->where->equalTo('status', $ssFilter['filter_status']);
                }

                if (isset($ssFilter['filter_products_type']) && $ssFilter['filter_products_type'] != '') {
                    $select->where->equalTo('products_type_id', $ssFilter['filter_products_type']);
                }

                if (isset($ssFilter['filter_trademark']) && $ssFilter['filter_trademark'] != '') {
                    $select->where->equalTo('trademark_id', $ssFilter['filter_trademark']);
                }

                if (isset($ssFilter['filter_keyword']) && $ssFilter['filter_keyword'] != '') {
                    $select->where->NEST
                        ->like('name', '%' . $ssFilter['filter_keyword'] . '%')
                        ->or
                        ->like('code', '%' . $ssFilter['filter_keyword'] . '%')
                        ->UNNEST;
                }
            })->count();
        }

        if ($options['task'] == 'list-search') {
            $result = $this->tableGateway->select(function (Select $select) use ($arrParam, $options) {
                $ssFilter = $arrParam['ssFilter'];

                $select
                    -> join(TABLE_PRODUCTS_PRICE, TABLE_PRODUCTS .'.id = '. TABLE_PRODUCTS_PRICE .'.products_id', array( 'price'), 'inner')
                    -> join(TABLE_PRODUCTS_INVENTORY, TABLE_PRODUCTS .'.id = '. TABLE_PRODUCTS_INVENTORY .'.products_id', array( 'quantity' ), 'inner')
                    -> join(TABLE_CUSTOMER_TYPE, TABLE_CUSTOMER_TYPE .'.id = '. TABLE_PRODUCTS_PRICE .'.customer_type_id', array( 'customer_type_id' => 'id', 'customer_type_name' => 'name' ), 'inner')
                    -> join(TABLE_WAREHOUSE, TABLE_WAREHOUSE .'.id = '. TABLE_PRODUCTS_INVENTORY .'.warehouse_id', array( 'warehouse_id' => 'id', 'warehouse_name' => 'name' ), 'inner')
                ;


                if(isset($ssFilter['filter_status']) && $ssFilter['filter_status'] != '') {
                    $select->where->equalTo(TABLE_PRODUCTS.'.status', $ssFilter['filter_status']);
                }

                if(isset($ssFilter['filter_products_type']) && $ssFilter['filter_products_type'] != '') {
                    $select->where->equalTo(TABLE_PRODUCTS.'.products_type_id', $ssFilter['filter_products_type']);
                }

                if(isset($ssFilter['filter_trademark']) && $ssFilter['filter_trademark'] != '') {
                    $select->where->equalTo(TABLE_PRODUCTS.'.trademark_id', $ssFilter['filter_trademark']);
                }

                if(isset($ssFilter['filter_customer_type'])) {
                    $select->where->equalTo(TABLE_PRODUCTS_PRICE.'.customer_type_id', $ssFilter['filter_customer_type']);
                }

                if(isset($ssFilter['filter_warehouse'])) {
                    $select->where->equalTo(TABLE_PRODUCTS_INVENTORY.'.warehouse_id', $ssFilter['filter_warehouse']);
                }

                if(isset($ssFilter['filter_keyword']) && $ssFilter['filter_keyword'] != '') {
                    $select->where->NEST
                        ->like(TABLE_PRODUCTS.'.name', '%'. $ssFilter['filter_keyword'] . '%')
                        ->or
                        ->like(TABLE_PRODUCTS.'.code', '%'. $ssFilter['filter_keyword'] . '%')
                        ->UNNEST;
                }

            })->count();
        }

        return $result;
    }

    public function listItem($arrParam = null, $options = null)
    {

        if ($options['task'] == 'list-item') {
            $result = $this->tableGateway->select(function (Select $select) use ($arrParam, $options) {
                $paginator = $arrParam['paginator'];
                $ssFilter = $arrParam['ssFilter'];

                if (!isset($options['paginator']) || $options['paginator'] == true) {
                    $select->limit($paginator['itemCountPerPage'])
                        ->offset(($paginator['currentPageNumber'] - 1) * $paginator['itemCountPerPage']);
                }

                $select->order(array('ordering' => 'ASC'));


                if (isset($ssFilter['filter_status']) && $ssFilter['filter_status'] != '') {
                    $select->where->equalTo('status', $ssFilter['filter_status']);
                }

                if (isset($ssFilter['filter_products_type']) && $ssFilter['filter_products_type'] != '') {
                    $select->where->equalTo('products_type_id', $ssFilter['filter_products_type']);
                }

                if (isset($ssFilter['filter_trademark']) && $ssFilter['filter_trademark'] != '') {
                    $select->where->equalTo('trademark_id', $ssFilter['filter_trademark']);
                }

                if (isset($ssFilter['filter_keyword']) && $ssFilter['filter_keyword'] != '') {
                    $select->where->NEST
                        ->like('name', '%' . $ssFilter['filter_keyword'] . '%')
                        ->or
                        ->like('code', '%' . $ssFilter['filter_keyword'] . '%')
                        ->UNNEST;
                }
            });
        }
        if ($options['task'] == 'list-full') {
            $result = $this->tableGateway->select(function (Select $select) use ($arrParam, $options) {
                $ssFilter = $arrParam['ssFilter'];
                $columns = [ 'id', 'code', 'name', 'name_vat', 'products_type_id', 'trademark_id', 'unit_id', 'cost_price', 'min', 'max', 'length', 'width', 'height', 'weight'];

                // 2. Build cột động cho Giá
                foreach ($arrParam['customer_type'] as $id => $alias) {
                    $columns[$id] = new \Zend\Db\Sql\Expression("MAX(CASE WHEN pp.customer_type_id = '$id' THEN pp.price END)");
                }

                // 3. Build cột động cho Kho
                foreach ($arrParam['warehouse'] as $id => $alias) {
                    $columns[$id] = new \Zend\Db\Sql\Expression("MAX(CASE WHEN pi.warehouse_id = '$id' THEN pi.quantity END)");
                }

                $select->columns($columns);

                // 4. Thực hiện Join
                // Gán alias 'p' cho bảng chính để các biểu thức MAX CASE ở trên chạy đúng
                $select->quantifier(Select::QUANTIFIER_DISTINCT);

                $select->join(array('pp' => TABLE_PRODUCTS_PRICE), TABLE_PRODUCTS . '.id = pp.products_id', [], $select::JOIN_LEFT);

                $select->join( array('pi' => TABLE_PRODUCTS_INVENTORY), TABLE_PRODUCTS . '.id = pi.products_id', [], $select::JOIN_LEFT );

                if (isset($ssFilter['filter_products_type']) && $ssFilter['filter_products_type'] != '') {
                    $select->where->equalTo(TABLE_PRODUCTS . '.products_type_id', $ssFilter['filter_products_type']);
                }

                if (isset($ssFilter['filter_trademark']) && $ssFilter['filter_trademark'] != '') {
                    $select->where->equalTo(TABLE_PRODUCTS . '.trademark_id', $ssFilter['filter_trademark']);
                }

                if (isset($ssFilter['filter_keyword']) && $ssFilter['filter_keyword'] != '') {
                    $select->where->NEST
                        ->like(TABLE_PRODUCTS . '.name', '%' . $ssFilter['filter_keyword'] . '%')
                        ->or
                        ->like(TABLE_PRODUCTS . '.code', '%' . $ssFilter['filter_keyword'] . '%')
                        ->UNNEST;
                }

                if (isset($ssFilter['limit']) && $ssFilter['limit'] != '') {
                    $select->limit($ssFilter['limit']);
                }

                // 5. Group by ID sản phẩm
                $select->group($this->tableGateway->getTable() . '.id');

                // Tùy chọn: Sắp xếp
                $select->order($this->tableGateway->getTable() . '.name ASC');
            });
        }

        if($options['task'] == 'list-search') {
            $result	= $this->tableGateway->select(function (Select $select) use ($arrParam, $options){
                $paginator = $arrParam['paginator'];
                $ssFilter  = $arrParam['ssFilter'];

                if(!isset($options['paginator']) || $options['paginator'] == true) {
                    $select -> limit($paginator['itemCountPerPage'])
                        -> offset(($paginator['currentPageNumber'] - 1) * $paginator['itemCountPerPage']);
                }

                $select
                    -> join(TABLE_PRODUCTS_PRICE, TABLE_PRODUCTS .'.id = '. TABLE_PRODUCTS_PRICE .'.products_id', array( 'price'), 'inner')
                    -> join(TABLE_PRODUCTS_INVENTORY, TABLE_PRODUCTS .'.id = '. TABLE_PRODUCTS_INVENTORY .'.products_id', array( 'quantity' ), 'inner')
                    -> join(TABLE_CUSTOMER_TYPE, TABLE_CUSTOMER_TYPE .'.id = '. TABLE_PRODUCTS_PRICE .'.customer_type_id', array( 'customer_type_id' => 'id', 'customer_type_name' => 'name' ), 'inner')
                    -> join(TABLE_WAREHOUSE, TABLE_WAREHOUSE .'.id = '. TABLE_PRODUCTS_INVENTORY .'.warehouse_id', array( 'warehouse_id' => 'id', 'warehouse_name' => 'name' ), 'inner')
                ;


                if(isset($ssFilter['filter_status']) && $ssFilter['filter_status'] != '') {
                    $select->where->equalTo(TABLE_PRODUCTS.'.status', $ssFilter['filter_status']);
                }

                if(isset($ssFilter['filter_products_type']) && $ssFilter['filter_products_type'] != '') {
                    $select->where->equalTo(TABLE_PRODUCTS.'.products_type_id', $ssFilter['filter_products_type']);
                }

                if(isset($ssFilter['filter_trademark']) && $ssFilter['filter_trademark'] != '') {
                    $select->where->equalTo(TABLE_PRODUCTS.'.trademark_id', $ssFilter['filter_trademark']);
                }

                if(isset($ssFilter['filter_customer_type'])) {
                    $select->where->equalTo(TABLE_PRODUCTS_PRICE.'.customer_type_id', $ssFilter['filter_customer_type']);
                }

                if(isset($ssFilter['filter_warehouse'])) {
                    $select->where->equalTo(TABLE_PRODUCTS_INVENTORY.'.warehouse_id', $ssFilter['filter_warehouse']);
                }

                if(isset($ssFilter['filter_keyword']) && $ssFilter['filter_keyword'] != '') {
                    $select->where->NEST
                        ->like(TABLE_PRODUCTS.'.name', '%'. $ssFilter['filter_keyword'] . '%')
                        ->or
                        ->like(TABLE_PRODUCTS.'.code', '%'. $ssFilter['filter_keyword'] . '%')
                        ->UNNEST;
                }
                $select -> order(array(TABLE_PRODUCTS.'.name' => 'ASC'));
            });
        }

        if ($options['task'] == 'cache') {
            $cache = $this->getServiceLocator()->get('cache');
            $cache_key = 'Products';
            $result = $cache->getItem($cache_key);

            if (empty($result)) {
                $items = $this->tableGateway->select(function (Select $select) use ($arrParam) {
                    $select->order(array('ordering' => 'ASC', 'name' => 'ASC'));
                });
                $result = \ZendX\Functions\CreateArray::create($items, array('key' => 'id', 'value' => 'object'));

                $cache->setItem($cache_key, $result);
            }
        }

        return $result;
    }

    public function getItem($arrParam = null, $options = null)
    {

        if ($options == null) {
            $result = $this->tableGateway->select(function (Select $select) use ($arrParam, $options) {
                $select->where->equalTo('id', $arrParam['id']);
            })->current();
        }

        if ($options['task'] == 'code') {
            $result = $this->tableGateway->select(function (Select $select) use ($arrParam, $options) {
                $select->where->equalTo('code', $arrParam['code']);
                if (!empty($arrParam['status'])) {
                    $select->where->equalTo('status', $arrParam['status']);
                }

            })->current();
        }

        if ($options['task'] == 'full') {
            $result = $this->tableGateway->select(function (Select $select) use ($arrParam, $options) {
                $select->where->equalTo(TABLE_PRODUCTS.'.id', $arrParam['id']);
                $select
                    -> join(TABLE_PRODUCTS_PRICE, TABLE_PRODUCTS .'.id = '. TABLE_PRODUCTS_PRICE .'.products_id', array( 'price'), 'inner')
                    -> join(TABLE_PRODUCTS_INVENTORY, TABLE_PRODUCTS .'.id = '. TABLE_PRODUCTS_INVENTORY .'.products_id', array( 'quantity' ), 'inner')
                    -> join(TABLE_CUSTOMER_TYPE, TABLE_CUSTOMER_TYPE .'.id = '. TABLE_PRODUCTS_PRICE .'.customer_type_id', array( 'customer_type_id' => 'id', 'customer_type_name' => 'name' ), 'inner')
                    -> join(TABLE_WAREHOUSE, TABLE_WAREHOUSE .'.id = '. TABLE_PRODUCTS_INVENTORY .'.warehouse_id', array( 'warehouse_id' => 'id', 'warehouse_name' => 'name' ), 'inner')
                    -> join(TABLE_PRODUCTS_TYPE, TABLE_PRODUCTS_TYPE .'.id = '. TABLE_PRODUCTS .'.products_type_id', array( 'products_type_name' => 'name'), 'inner')
                ;
                $select->where->equalTo(TABLE_PRODUCTS_INVENTORY.'.warehouse_id', $arrParam['warehouse_id']);
                $select->where->equalTo(TABLE_PRODUCTS_PRICE.'.customer_type_id', $arrParam['customer_type_id']);
            })->current();
        }

        return $result;
    }

    public function saveItem($arrParam = null, $options = null)
    {
        $arrData = $arrParam['data'];
        $arrItem = $arrParam['item'];
        $arrRoute = $arrParam['route'];

        $date = new \ZendX\Functions\Date();
        $number = new \ZendX\Functions\Number();
        $filter = new \ZendX\Filter\Purifier();
        $gid = new \ZendX\Functions\Gid();
        if ($options['task'] == 'add-item') {
            $id = $gid->getId();

            $data = array(
                'id' => $id,
                'name' => $arrData['name'],
                'name_vat' => $arrData['name_vat'],
                'code' => $arrData['code'],
                'products_type_id' => $arrData['products_type_id'],
                'trademark_id' => $arrData['trademark_id'],
                'unit_id' => $arrData['unit_id'],
                'cost_price' => $number->formatToData($arrData['cost_price']),
                'cost_bh' => $number->formatToData($arrData['cost_bh']),
                'min' => $number->formatToData($arrData['min']),
                'max' => $number->formatToData($arrData['max']),
                'length' => $number->formatToData($arrData['length']),
                'width' => $number->formatToData($arrData['width']),
                'height' => $number->formatToData($arrData['height']),
                'weight' => $number->formatToData($arrData['weight']),
                'note' => $arrData['note'],
                'created' => date('Y-m-d H:i:s'),
                'created_by' => $this->userInfo->getUserInfo('id'),
                'status' => 1,
            );

//            $result = $this->tableGateway->insert($data);
//            if (!$result) {
//                throw new \Exception('Insert Products table failed');
//            }
//            return $id;

            try {
                $this->tableGateway->insert($data);
                return $id;
            } catch (\Exception $e) {
                throw new \Exception('Insert Products Table failed: ' . $e->getMessage());
            }
        }

        if ($options['task'] == 'edit-item') {
            $id = $arrData['id'];

            $data = array();

            if(isset($arrData['name'])) {
                $data['name'] = $arrData['name'];
            }
            if(isset($arrData['name_vat'])) {
                $data['name_vat'] = $arrData['name_vat'];
            }
            if(isset($arrData['code'])) {
                $data['code'] = $arrData['code'];
            }
            if(isset($arrData['products_type_id'])) {
                $data['products_type_id'] = $arrData['products_type_id'];
            }
            if(isset($arrData['trademark_id'])) {
                $data['trademark_id'] = $arrData['trademark_id'];
            }
            if(isset($arrData['unit_id'])) {
                $data['unit_id'] = $arrData['unit_id'];
            }
            if(isset($arrData['cost_price'])) {
                $data['cost_price'] = $number->formatToData($arrData['cost_price']);
            }
            if(isset($arrData['cost_bh'])) {
                $data['cost_bh'] = $number->formatToData($arrData['cost_bh']);
            }
            if(isset($arrData['min'])) {
                $data['min'] = $number->formatToData($arrData['min']);
            }
            if(isset($arrData['max'])) {
                $data['max'] = $number->formatToData($arrData['max']);
            }
            if(isset($arrData['length'])) {
                $data['length'] = $number->formatToData($arrData['length']);
            }
            if(isset($arrData['width'])) {
                $data['width'] = $number->formatToData($arrData['width']);
            }
            if(isset($arrData['height'])) {
                $data['height'] = $number->formatToData($arrData['height']);
            }
            if(isset($arrData['weight'])) {
                $data['weight'] = $number->formatToData($arrData['weight']);
            }
            if(isset($arrData['note'])) {
                $data['note'] = $arrData['note'];
            }

            try {
                $this->tableGateway->update($data, ['id' => $id]);
                return $id;

            } catch (\Exception $e) {
                throw new \Exception('Update Products Table failed: ' . $e->getMessage());
            }
        }
    }

    public function changeStatus($arrParam = null, $options = null)
    {
        if ($options['task'] == 'change-status') {
            $result = $this->defaultStatus($arrParam, null);
        }
        return $result;
    }

    public function changeOrdering($arrParam = null, $options = null)
    {
        if ($options['task'] == 'change-ordering') {
            $result = $this->defaultOrdering($arrParam, null);
        }
        return $result;
    }

    public function deleteItem($arrParam = null, $options = null)
    {
        if ($options['task'] == 'delete-item') {
            $arrData = $arrParam['data'];

            $where = new Where();
            $where->in('id', $arrData['cid']);
            $result = $this->tableGateway->delete($where);
        }
        return $result;
    }
}