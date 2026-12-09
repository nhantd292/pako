<?php
namespace Admin\Model;

use Zend\Db\Sql\Select;
use Zend\Db\Sql\Where;
use Zend\Db\Sql\Expression;

class ContractDetailTable extends DefaultTable {

    public function countItem($arrParam = null, $options = null){
	    if($options['task'] == 'list-item') {
	        $result	= $this->tableGateway->select(function (Select $select) use ($arrParam, $options){

                $date       = new \ZendX\Functions\Date();
                $number     = new \ZendX\Functions\Number();
                $ssFilter   = $arrParam['ssFilter'];
                
                $select -> columns(array('count' => new \Zend\Db\Sql\Expression('COUNT(1)')));

                $select -> join(TABLE_CONTRACT, TABLE_CONTRACT .'.id = '. TABLE_CONTRACT_DETAIL .'.contract_id', array('contract_code' => 'code', 'contract_date'=> 'date'), 'inner');
                $select -> join(TABLE_PRODUCTS, TABLE_PRODUCTS .'.id = '. TABLE_CONTRACT_DETAIL .'.product_id', array(), 'inner');

                $select -> order(array(TABLE_CONTRACT_DETAIL .'.contract_id' => 'DESC'));
                $select -> where -> equalTo(TABLE_CONTRACT .'.delete', 0);

                if(isset($ssFilter['filter_contact_id']) && $ssFilter['filter_contact_id'] != '') {
                    $select->where->equalTo(TABLE_CONTRACT.'.contact_id', $ssFilter['filter_contact_id']);
                }

                if(isset($ssFilter['filter_customer_id']) && $ssFilter['filter_customer_id'] != '') {
                    $select->where->equalTo(TABLE_CONTRACT.'.contact_id', $ssFilter['filter_customer_id']);
                }

                if(isset($ssFilter['filter_user']) && $ssFilter['filter_user'] != '') {
                    $select->where->equalTo(TABLE_CONTRACT.'.user_id', $ssFilter['filter_user']);
                }

//                if(isset($ssFilter['filter_state']) && $ssFilter['filter_state'] != '') {
//                    $select->where->equalTo(TABLE_CONTRACT.'.state', $ssFilter['filter_state']);
//                }
                if(!empty($ssFilter['filter_state'])) {
                    if (in_array($ssFilter['filter_state'], [1, 2])) {
                        $select -> where -> equalTo(TABLE_CONTRACT .'.return_status', $ssFilter['filter_state']);
                    }
                    else{
                        $select -> where -> equalTo(TABLE_CONTRACT .'.state', $ssFilter['filter_state']);
                        $select -> where -> notEqualTo(TABLE_CONTRACT .'.return_status', 2);
                    }
                }

                if(isset($ssFilter['filter_inventory_id']) && $ssFilter['filter_inventory_id'] != '') {
                    $select->where->equalTo(TABLE_CONTRACT.'.inventory_id', $ssFilter['filter_inventory_id']);
                }

                if(isset($ssFilter['filter_numbers_return']) && $ssFilter['filter_numbers_return'] == 1) {
                    $select->where->expression(TABLE_CONTRACT_DETAIL . '.numbers > ' . TABLE_CONTRACT_DETAIL . '.numbers_return',array());
                }

                if(isset($ssFilter['filter_products_type']) && $ssFilter['filter_products_type'] != '') {
                    $select->where->equalTo(TABLE_PRODUCTS.'.products_type_id', $ssFilter['filter_products_type']);
                }

                $date_type = 'date';
                if(!empty($ssFilter['filter_date_type'])) {
                    $date_type = $ssFilter['filter_date_type'];
                }
                if(!empty($ssFilter['filter_date_begin']) && !empty($ssFilter['filter_date_end'])) {
                    $select -> where -> NEST
                        -> greaterThanOrEqualTo(TABLE_CONTRACT .'.'.$date_type, $date->formatToData($ssFilter['filter_date_begin']))
                        ->AND
                        -> lessThanOrEqualTo(TABLE_CONTRACT .'.'.$date_type, $date->formatToData($ssFilter['filter_date_end']. ' 23:59:59') )
                        -> UNNEST;
                } elseif (!empty($ssFilter['filter_date_begin'])) {
                    $select->where->greaterThanOrEqualTo(TABLE_CONTRACT .'.'.$date_type, $date->formatToData($ssFilter['filter_date_begin']));
                } elseif (!empty($ssFilter['filter_date_end'])) {
                    $select->where->lessThanOrEqualTo(TABLE_CONTRACT .'.'.$date_type, $date->formatToData($ssFilter['filter_date_end']. ' 23:59:59') );
                }

                if(isset($ssFilter['filter_keyword']) && $ssFilter['filter_keyword'] != '') {
                    $filter_keyword = trim($ssFilter['filter_keyword']);
                    $select -> where -> NEST
                        -> like(TABLE_CONTRACT. '.code', '%'. $filter_keyword .'%')
                        ->Or
                        -> like(TABLE_CONTRACT_DETAIL. '.full_name', '%'. $filter_keyword .'%')
                        ->Or
                        -> like(TABLE_CONTRACT_DETAIL. '.code', '%'. $filter_keyword .'%')
                        -> UNNEST;
                }
            })->current();
	    }
	    
	    return $result->count;
	}
	
	public function listItem($arrParam = null, $options = null){
		if($options['task'] == 'list-item') {
			$result	= $this->tableGateway->select(function (Select $select) use ($arrParam, $options){
                $paginator  = $arrParam['paginator'];
                $ssFilter   = $arrParam['ssFilter'];
                $date       = new \ZendX\Functions\Date();
				$number     = new \ZendX\Functions\Number();
				$userInfo = new \ZendX\System\UserInfo();
				$permission = $userInfo->getPermissionOfUser();

                if(!isset($options['paginator']) || $options['paginator'] == true) {
                    $select -> limit($paginator['itemCountPerPage'])
                        -> offset(($paginator['currentPageNumber'] - 1) * $paginator['itemCountPerPage']);
                }

                $select -> join(TABLE_CONTRACT, TABLE_CONTRACT .'.id = '. TABLE_CONTRACT_DETAIL .'.contract_id',
                    array(
                        'contract_code' => 'code',
                        'contract_date'=> 'date',
                        'contract_vat' => 'vat',
                        'contract_created_by' => 'created_by',
                        'contract_price_total' => 'price_total',
                        'option_mtt' => 'option_mtt',
                        'customer_name' => 'name',
                        'customer_phone' => 'phone',
                        'company_user',
                        'company_phone',
                        'company_name',
                        'company_mst',
                        'company_address',
                        'company_email',
                        'location_city_id',
                        'location_district_id',
                        'state')
                    , 'inner');
                $select -> join(TABLE_PRODUCTS, TABLE_PRODUCTS .'.id = '. TABLE_CONTRACT_DETAIL .'.product_id', array('products_unit_id' => 'unit_id', 'products_name_vat' => 'name_vat'), 'inner');

                $select -> order(array(TABLE_CONTRACT .'.created' => 'DESC'));

                $select -> where -> equalTo(TABLE_CONTRACT .'.delete', 0);

                if(isset($ssFilter['filter_contact_id']) && $ssFilter['filter_contact_id'] != '') {
                    $select->where->equalTo(TABLE_CONTRACT.'.contact_id', $ssFilter['filter_contact_id']);
                }

                if(isset($ssFilter['filter_customer_id']) && $ssFilter['filter_customer_id'] != '') {
                    $select->where->equalTo(TABLE_CONTRACT.'.contact_id', $ssFilter['filter_customer_id']);
                }

                if(isset($ssFilter['filter_user']) && $ssFilter['filter_user'] != '') {
                    $select->where->equalTo(TABLE_CONTRACT.'.user_id', $ssFilter['filter_user']);
                }

//                if(isset($ssFilter['filter_state']) && $ssFilter['filter_state'] != '') {
//                    $select->where->equalTo(TABLE_CONTRACT.'.state', $ssFilter['filter_state']);
//                }
                if(!empty($ssFilter['filter_state'])) {
                    if (in_array($ssFilter['filter_state'], [1, 2])) {
                        $select -> where -> equalTo(TABLE_CONTRACT .'.return_status', $ssFilter['filter_state']);
                    }
                    else{
                        $select -> where -> equalTo(TABLE_CONTRACT .'.state', $ssFilter['filter_state']);
                        $select -> where -> notEqualTo(TABLE_CONTRACT .'.return_status', 2);
                    }
                }

                if(isset($ssFilter['filter_inventory_id']) && $ssFilter['filter_inventory_id'] != '') {
                    $select->where->equalTo(TABLE_CONTRACT.'.inventory_id', $ssFilter['filter_inventory_id']);
                }

                if(isset($ssFilter['filter_numbers_return']) && $ssFilter['filter_numbers_return'] == 1) {
                    $select->where->expression(TABLE_CONTRACT_DETAIL . '.numbers > ' . TABLE_CONTRACT_DETAIL . '.numbers_return',array());
                }

                if(isset($ssFilter['filter_products_type']) && $ssFilter['filter_products_type'] != '') {
                    $select->where->equalTo(TABLE_PRODUCTS.'.products_type_id', $ssFilter['filter_products_type']);
                }

                if(isset($ssFilter['cid']) && $ssFilter['cid'] != '') {
                    $select -> where -> in(TABLE_CONTRACT .'.id', $ssFilter['cid']);
                }


                $date_type = 'date';
                if(!empty($ssFilter['filter_date_type'])) {
                    $date_type = $ssFilter['filter_date_type'];
                }
                if(!empty($ssFilter['filter_date_begin']) && !empty($ssFilter['filter_date_end'])) {
                    $select -> where -> NEST
                        -> greaterThanOrEqualTo(TABLE_CONTRACT .'.'.$date_type, $date->formatToData($ssFilter['filter_date_begin']))
                        ->AND
                        -> lessThanOrEqualTo(TABLE_CONTRACT .'.'.$date_type, $date->formatToData($ssFilter['filter_date_end']. ' 23:59:59') )
                        -> UNNEST;
                } elseif (!empty($ssFilter['filter_date_begin'])) {
                    $select->where->greaterThanOrEqualTo(TABLE_CONTRACT .'.'.$date_type, $date->formatToData($ssFilter['filter_date_begin']));
                } elseif (!empty($ssFilter['filter_date_end'])) {
                    $select->where->lessThanOrEqualTo(TABLE_CONTRACT .'.'.$date_type, $date->formatToData($ssFilter['filter_date_end']. ' 23:59:59') );
                }

                if(isset($ssFilter['filter_keyword']) && $ssFilter['filter_keyword'] != '') {
                    $filter_keyword = trim($ssFilter['filter_keyword']);
                    $select -> where -> NEST
                        -> like(TABLE_CONTRACT. '.code', '%'. $filter_keyword .'%')
                        ->Or
                        -> like(TABLE_CONTRACT_DETAIL. '.full_name', '%'. $filter_keyword .'%')
                        ->Or
                        -> like(TABLE_CONTRACT_DETAIL. '.code', '%'. $filter_keyword .'%')// mã sản phẩm
                        -> UNNEST;
                }
    		});
		}

		# Lấy tổng số giá vốn trong tiêu đề của sản phẩm đã bán
        if($options['task'] == 'list-item-total-cost') {
            $result = $this->tableGateway->select(function (Select $select) use ($arrParam, $options){
                $ssFilter   = $arrParam['ssFilter'];
                $date       = new \ZendX\Functions\Date();

                // 1. CHỈ SELECT CỘT TỔNG (Dùng \Zend\Db\Sql\Expression)
                $select->columns(array(
                    'total_cost' => new \Zend\Db\Sql\Expression('SUM(' . TABLE_CONTRACT_DETAIL . '.numbers * ' . TABLE_CONTRACT_DETAIL . '.cost)'),
                    'total_cost_bh' => new \Zend\Db\Sql\Expression('COALESCE(SUM(' . TABLE_CONTRACT_DETAIL . '.numbers * ' . TABLE_CONTRACT_DETAIL . '.cost_bh), 0)'),
                ));

                // 2. GIỮ NGUYÊN CÁC JOIN (cần thiết để WHERE hoạt động, nhưng không cần lấy data nên để array rỗng)
                $select -> join(TABLE_CONTRACT, TABLE_CONTRACT .'.id = '. TABLE_CONTRACT_DETAIL .'.contract_id', array(), 'inner');
                $select -> join(TABLE_PRODUCTS, TABLE_PRODUCTS .'.id = '. TABLE_CONTRACT_DETAIL .'.product_id', array(), 'inner');

                // KO DÙNG LIMIT, OFFSET VÀ ORDER BY Ở ĐÂY

                // 3. COPY NGUYÊN XI CÁC ĐIỀU KIỆN WHERE TỪ 'list-item' XUỐNG
                if(isset($ssFilter['filter_contact_id']) && $ssFilter['filter_contact_id'] != '') {
                    $select->where->equalTo(TABLE_CONTRACT.'.contact_id', $ssFilter['filter_contact_id']);
                }
                if(isset($ssFilter['filter_customer_id']) && $ssFilter['filter_customer_id'] != '') {
                    $select->where->equalTo(TABLE_CONTRACT.'.contact_id', $ssFilter['filter_customer_id']);
                }
                if(isset($ssFilter['filter_user']) && $ssFilter['filter_user'] != '') {
                    $select->where->equalTo(TABLE_CONTRACT.'.user_id', $ssFilter['filter_user']);
                }
                if(!empty($ssFilter['filter_state'])) {
                    if (in_array($ssFilter['filter_state'], [1, 2])) {
                        $select -> where -> equalTo(TABLE_CONTRACT .'.return_status', $ssFilter['filter_state']);
                    }
                    else{
                        $select -> where -> equalTo(TABLE_CONTRACT .'.state', $ssFilter['filter_state']);
                        $select -> where -> notEqualTo(TABLE_CONTRACT .'.return_status', 2);
                    }
                }
                if(isset($ssFilter['filter_inventory_id']) && $ssFilter['filter_inventory_id'] != '') {
                    $select->where->equalTo(TABLE_CONTRACT.'.inventory_id', $ssFilter['filter_inventory_id']);
                }
                if(isset($ssFilter['filter_numbers_return']) && $ssFilter['filter_numbers_return'] == 1) {
                    $select->where->expression(TABLE_CONTRACT_DETAIL . '.numbers > ' . TABLE_CONTRACT_DETAIL . '.numbers_return',array());
                }
                if(isset($ssFilter['filter_products_type']) && $ssFilter['filter_products_type'] != '') {
                    $select->where->equalTo(TABLE_PRODUCTS.'.products_type_id', $ssFilter['filter_products_type']);
                }
                if(isset($ssFilter['cid']) && $ssFilter['cid'] != '') {
                    $select -> where -> in(TABLE_CONTRACT .'.id', $ssFilter['cid']);
                }
                $date_type = 'date';
                if(!empty($ssFilter['filter_date_type'])) {
                    $date_type = $ssFilter['filter_date_type'];
                }
                if(!empty($ssFilter['filter_date_begin']) && !empty($ssFilter['filter_date_end'])) {
                    $select -> where -> NEST
                        -> greaterThanOrEqualTo(TABLE_CONTRACT .'.'.$date_type, $date->formatToData($ssFilter['filter_date_begin']))
                        ->AND
                        -> lessThanOrEqualTo(TABLE_CONTRACT .'.'.$date_type, $date->formatToData($ssFilter['filter_date_end']. ' 23:59:59') )
                        -> UNNEST;
                } elseif (!empty($ssFilter['filter_date_begin'])) {
                    $select->where->greaterThanOrEqualTo(TABLE_CONTRACT .'.'.$date_type, $date->formatToData($ssFilter['filter_date_begin']));
                } elseif (!empty($ssFilter['filter_date_end'])) {
                    $select->where->lessThanOrEqualTo(TABLE_CONTRACT .'.'.$date_type, $date->formatToData($ssFilter['filter_date_end']. ' 23:59:59') );
                }
                if(isset($ssFilter['filter_keyword']) && $ssFilter['filter_keyword'] != '') {
                    $filter_keyword = trim($ssFilter['filter_keyword']);
                    $select -> where -> NEST
                        -> like(TABLE_CONTRACT. '.code', '%'. $filter_keyword .'%')
                        ->Or
                        -> like(TABLE_CONTRACT_DETAIL. '.full_name', '%'. $filter_keyword .'%')
                        ->Or
                        -> like(TABLE_CONTRACT_DETAIL. '.code', '%'. $filter_keyword .'%')
                        -> UNNEST;
                }
            });

            // Vì kết quả chỉ trả về 1 dòng duy nhất chứa tổng, ta gọi current() luôn
            return $result->current();
        }

		# Lấy tổng số tiền hàng hoàn trong tiêu đề của sản phẩm đã bán
        if($options['task'] == 'list-item-total-return') {
            $result = $this->tableGateway->select(function (Select $select) use ($arrParam, $options){
                $ssFilter   = $arrParam['ssFilter'];
                $date       = new \ZendX\Functions\Date();

                // 1. CHỈ SELECT CỘT TỔNG (Dùng \Zend\Db\Sql\Expression)
                $select->columns(array(
                    'total_return' => new \Zend\Db\Sql\Expression('SUM(' . TABLE_CONTRACT_DETAIL . '.numbers_return * ' . TABLE_CONTRACT_DETAIL . '.price)')
                ));

                // 2. GIỮ NGUYÊN CÁC JOIN (cần thiết để WHERE hoạt động, nhưng không cần lấy data nên để array rỗng)
                $select -> join(TABLE_CONTRACT, TABLE_CONTRACT .'.id = '. TABLE_CONTRACT_DETAIL .'.contract_id', array(), 'inner');
                $select -> join(TABLE_PRODUCTS, TABLE_PRODUCTS .'.id = '. TABLE_CONTRACT_DETAIL .'.product_id', array(), 'inner');

                // KO DÙNG LIMIT, OFFSET VÀ ORDER BY Ở ĐÂY

                // 3. COPY NGUYÊN XI CÁC ĐIỀU KIỆN WHERE TỪ 'list-item' XUỐNG
                if(isset($ssFilter['filter_contact_id']) && $ssFilter['filter_contact_id'] != '') {
                    $select->where->equalTo(TABLE_CONTRACT.'.contact_id', $ssFilter['filter_contact_id']);
                }
                if(isset($ssFilter['filter_customer_id']) && $ssFilter['filter_customer_id'] != '') {
                    $select->where->equalTo(TABLE_CONTRACT.'.contact_id', $ssFilter['filter_customer_id']);
                }
                if(isset($ssFilter['filter_user']) && $ssFilter['filter_user'] != '') {
                    $select->where->equalTo(TABLE_CONTRACT.'.user_id', $ssFilter['filter_user']);
                }
                if(!empty($ssFilter['filter_state'])) {
                    if (in_array($ssFilter['filter_state'], [1, 2])) {
                        $select -> where -> equalTo(TABLE_CONTRACT .'.return_status', $ssFilter['filter_state']);
                    }
                    else{
                        $select -> where -> equalTo(TABLE_CONTRACT .'.state', $ssFilter['filter_state']);
                        $select -> where -> notEqualTo(TABLE_CONTRACT .'.return_status', 2);
                    }
                }
                if(isset($ssFilter['filter_inventory_id']) && $ssFilter['filter_inventory_id'] != '') {
                    $select->where->equalTo(TABLE_CONTRACT.'.inventory_id', $ssFilter['filter_inventory_id']);
                }
                if(isset($ssFilter['filter_numbers_return']) && $ssFilter['filter_numbers_return'] == 1) {
                    $select->where->expression(TABLE_CONTRACT_DETAIL . '.numbers > ' . TABLE_CONTRACT_DETAIL . '.numbers_return',array());
                }
                if(isset($ssFilter['filter_products_type']) && $ssFilter['filter_products_type'] != '') {
                    $select->where->equalTo(TABLE_PRODUCTS.'.products_type_id', $ssFilter['filter_products_type']);
                }
                if(isset($ssFilter['cid']) && $ssFilter['cid'] != '') {
                    $select -> where -> in(TABLE_CONTRACT .'.id', $ssFilter['cid']);
                }
                $date_type = 'date';
                if(!empty($ssFilter['filter_date_type'])) {
                    $date_type = $ssFilter['filter_date_type'];
                }
                if(!empty($ssFilter['filter_date_begin']) && !empty($ssFilter['filter_date_end'])) {
                    $select -> where -> NEST
                        -> greaterThanOrEqualTo(TABLE_CONTRACT .'.'.$date_type, $date->formatToData($ssFilter['filter_date_begin']))
                        ->AND
                        -> lessThanOrEqualTo(TABLE_CONTRACT .'.'.$date_type, $date->formatToData($ssFilter['filter_date_end']. ' 23:59:59') )
                        -> UNNEST;
                } elseif (!empty($ssFilter['filter_date_begin'])) {
                    $select->where->greaterThanOrEqualTo(TABLE_CONTRACT .'.'.$date_type, $date->formatToData($ssFilter['filter_date_begin']));
                } elseif (!empty($ssFilter['filter_date_end'])) {
                    $select->where->lessThanOrEqualTo(TABLE_CONTRACT .'.'.$date_type, $date->formatToData($ssFilter['filter_date_end']. ' 23:59:59') );
                }
                if(isset($ssFilter['filter_keyword']) && $ssFilter['filter_keyword'] != '') {
                    $filter_keyword = trim($ssFilter['filter_keyword']);
                    $select -> where -> NEST
                        -> like(TABLE_CONTRACT. '.code', '%'. $filter_keyword .'%')
                        ->Or
                        -> like(TABLE_CONTRACT_DETAIL. '.full_name', '%'. $filter_keyword .'%')
                        ->Or
                        -> like(TABLE_CONTRACT_DETAIL. '.code', '%'. $filter_keyword .'%')
                        -> UNNEST;
                }
            });

            // Vì kết quả chỉ trả về 1 dòng duy nhất chứa tổng, ta gọi current() luôn
            return $result->current();
        }

//		if($options['task'] == 'list-ajax') {
//			$result	= $this->tableGateway->select(function (Select $select) use ($arrParam, $options){
//                $date       = new \ZendX\Functions\Date();
//				$number     = new \ZendX\Functions\Number();
//
//                $select -> join(TABLE_CONTRACT, TABLE_CONTRACT .'.id = '. TABLE_CONTRACT_DETAIL .'.contract_id', array('contract_code' => 'code'), 'inner');
//                $select -> order(array(TABLE_CONTRACT_DETAIL .'.created' => 'DESC'));
//
//                if(isset($arrParam['contract_id']) && $arrParam['contract_id'] != '') {
//                    $select->where->equalTo('contract_id', $arrParam['contract_id']);
//                }
//    		});
//		}

        if($options['task'] == 'list-ajax') {
            $result = $this->tableGateway->select(function (Select $select) use ($arrParam, $options) {
                $date   = new \ZendX\Functions\Date();
                $number = new \ZendX\Functions\Number();

                // 1. Join với bảng x_contract (TABLE_CONTRACT)
                $select->join(TABLE_CONTRACT, TABLE_CONTRACT . '.id = ' . TABLE_CONTRACT_DETAIL . '.contract_id',
                    array('contract_code' => 'code', 'sale_branch_id', 'user_id'),
                    $select::JOIN_INNER
                );

                // 2. Join với bảng x_products_price (Gộp cả 2 điều kiện vào đây)
                $select->join( TABLE_PRODUCTS_PRICE, TABLE_PRODUCTS_PRICE . '.customer_type_id = ' . TABLE_CONTRACT . '.customer_type_id ' . 'AND ' . TABLE_PRODUCTS_PRICE . '.products_id = ' . TABLE_CONTRACT_DETAIL . '.product_id',
                    array('products_price' => 'price'),
                    $select::JOIN_INNER
                );

                // 3. Join với bảng x_products (TABLE_CONTRACT)
                $select->join(TABLE_PRODUCTS, TABLE_PRODUCTS . '.id = ' . TABLE_CONTRACT_DETAIL . '.product_id',
                    array('products_id' => 'id', 'products_code' => 'code'),
                    $select::JOIN_INNER
                );

                // 3. Sắp xếp
                $select->order(array(TABLE_CONTRACT_DETAIL . '.created' => 'DESC'));

                // 4. Điều kiện lọc (Thêm tên bảng trước contract_id để an toàn)
                if(isset($arrParam['contract_id']) && $arrParam['contract_id'] != '') {
                    $select->where->equalTo(TABLE_CONTRACT_DETAIL . '.contract_id', $arrParam['contract_id']);
                }
            });
        }

        if($options['task'] == 'list-query') {
            $result = $this->tableGateway->getAdapter()->driver->getConnection()->execute($arrParam['query']);
        }
		
		return $result;
	}
	
	public function getItem($arrParam = null, $options = null){
	
		if($options == null) {
			$result	= $this->tableGateway->select(function (Select $select) use ($arrParam, $options){
			    $select -> where -> equalTo('id', $arrParam['id']);
    		})->toArray();
		}

		if($options['task'] == 'by-contract') {
			$result	= $this->tableGateway->select(function (Select $select) use ($arrParam, $options){
                $select -> join(TABLE_CONTRACT, TABLE_CONTRACT .'.id = '. TABLE_CONTRACT_DETAIL .'.contract_id', array('contract_code' => 'code', 'contract_date'=> 'date'), 'inner');

			    $select -> where -> equalTo('contract_id', $arrParam['contract_id']);
			    $select -> where -> equalTo('product_id', $arrParam['product_id']);
    		})->toArray();
		}
			
		return current($result);
	}
	
	public function saveItem($arrParam = null, $options = null){
        $arrData = $arrParam['data'];
        $arrItem = $arrParam['item'];
        $contract_id = $arrParam['contract_id'];
	    $gid     = new \ZendX\Functions\Gid();
        $number   = new \ZendX\Functions\Number();

        if($options['task'] == 'add-item') {
            $id = $gid->getId();
            $data = array(
                'id'            => $id,
                'contract_id'   => $contract_id,
                'full_name'     => $arrData['full_name'],
                'product_id'    => $arrData['product_id'],
                'code'          => $arrData['code'],
                'numbers'       => $arrData['numbers'],
                'price'         => $arrData['price'],
                'total'         => $arrData['total'],
                'cost'          => $arrData['cost'],
                'cost_bh'       => $arrData['cost_bh'],
                'total_cost'    => $arrData['total_cost'],
                'car_year'      => $arrData['car_year'],
                'weight'        => $arrData['weight'],
                'categoryId'    => $arrData['categoryId'],
                'categoryName'  => $arrData['categoryName'],

                'created'       => date('Y-m-d H:i:s'),
                'created_by'    => $this->userInfo->getUserInfo('id'),
            );

            try {
                $this->tableGateway->insert($data);
                return $id;

            } catch (\Exception $e) {
                throw new \Exception('Insert Contract Detail Table failed ('.$arrData['code'].'): ' . $e->getMessage());
            }
        }
        if($options['task'] == 'update-number') {
            $id = $arrData['id'];
            $data = array(
                'numbers_return' => $arrData['numbers_return'],
            );

            try {
                $this->tableGateway->update($data, array('id' => $id));
                return $id;

            } catch (\Exception $e) {
                throw new \Exception('update number return failed ('.$arrData['$id'].'): ' . $e->getMessage());
            }
        }

        if ($options['task'] == 'edit-cost') {
            $id = $arrData['id'];
            $data = array();
            $data['cost'] = $number->formatToData($arrData['cost']);
            $data['total_cost'] = $number->formatToData($arrData['cost']) * $arrItem['numbers'];

            try {
                $this->tableGateway->update($data, array('id' => $id));
                return true;
            } catch (\Exception $e) {
                throw new \Exception('Update contract Detail Table false: ' . $e->getMessage());
            }
        }

        if($options['task'] == 'delete_product_by_contract_id') {
            try {
                $sql_delete = "DELETE FROM ".TABLE_CONTRACT_DETAIL." WHERE ".TABLE_CONTRACT_DETAIL.".contract_id = '".$contract_id."'";
                $this->tableGateway->getAdapter()->driver->getConnection()->execute($sql_delete);
            } catch (\Exception $e) {
                throw new \Exception('Delete Contract Detail Table failed: ' . $e->getMessage());
            }
        }
	}
}





