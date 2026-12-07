<?php

namespace Admin\Controller;

use ZendX\Controller\ActionController;
use Zend\View\Model\ViewModel;
use Zend\Session\Container;
use Zend\Form\FormInterface;

require_once PATH_VENDOR . '/Fpdi/fpdf/fpdf.php';
require_once PATH_VENDOR . '/Fpdi/autoload.php';

use setasign\Fpdi\Fpdi;

class ContractController extends ActionController
{
    public $caption = 'Đơn hàng';

    public function init()
    {
        // Thiết lập options
        $this->_options['tableName'] = 'Admin\Model\ContractTable';
        $this->_options['formName'] = 'formAdminContract';

        // Thiết lập session filter
        $action = str_replace('-', '_', $this->_params['action']);
        $ssFilter = new Container(__CLASS__ . $action);

        $this->_params['ssFilter']['order_by'] = !empty($ssFilter->order_by) ? $ssFilter->order_by : 'date';
        $this->_params['ssFilter']['order'] = !empty($ssFilter->order) ? $ssFilter->order : 'DESC';
        $this->_params['ssFilter']['filter_keyword'] = $ssFilter->filter_keyword;
        $this->_params['ssFilter']['filter_date_type'] = $ssFilter->filter_date_type;
        $this->_params['ssFilter']['filter_date_begin'] = $ssFilter->filter_date_begin;
        $this->_params['ssFilter']['filter_date_end'] = $ssFilter->filter_date_end;
        $this->_params['ssFilter']['filter_date_type'] = $ssFilter->filter_date_type;
        $this->_params['ssFilter']['filter_sale_branch'] = $ssFilter->filter_sale_branch;
        $this->_params['ssFilter']['filter_sale_group'] = $ssFilter->filter_sale_group;
        $this->_params['ssFilter']['filter_user'] = $ssFilter->filter_user;
        $this->_params['ssFilter']['filter_delivery_id'] = $ssFilter->filter_delivery_id;
        $this->_params['ssFilter']['filter_product'] = $ssFilter->filter_product;
        $this->_params['ssFilter']['filter_bill_code'] = $ssFilter->filter_bill_code;
        $this->_params['ssFilter']['filter_status_type'] = $ssFilter->filter_status_type;
        $this->_params['ssFilter']['filter_status'] = $ssFilter->filter_status;
        $this->_params['ssFilter']['filter_state'] = $ssFilter->filter_state;
        $this->_params['ssFilter']['filter_coincider'] = $ssFilter->filter_coincider;
        $this->_params['ssFilter']['filter_unit_transport'] = $ssFilter->filter_unit_transport;
        $this->_params['ssFilter']['filter_returned'] = $ssFilter->filter_returned;
        $this->_params['ssFilter']['filter_send_ghtk'] = $ssFilter->filter_send_ghtk;
        $this->_params['ssFilter']['filter_category'] = $ssFilter->filter_category;
        $this->_params['ssFilter']['filter_product'] = $ssFilter->filter_product;
        $this->_params['ssFilter']['filter_update_kov_false'] = $ssFilter->filter_update_kov_false;
        $this->_params['ssFilter']['filter_production_type_id'] = $ssFilter->filter_production_type_id;
        $this->_params['ssFilter']['filter_shipper_id'] = $ssFilter->filter_shipper_id;
        $this->_params['ssFilter']['filter_care_status'] = $ssFilter->filter_care_status;
        $this->_params['ssFilter']['filter_marketer_status'] = $ssFilter->filter_marketer_status;
        $this->_params['ssFilter']['filter_marketer_id'] = $ssFilter->filter_marketer_id;
        $this->_params['ssFilter']['filter_inventory_id'] = $ssFilter->filter_inventory_id;
        $this->_params['ssFilter']['filter_customer_id'] = $ssFilter->filter_customer_id;
        $this->_params['ssFilter']['filter_invoice_type'] = $ssFilter->filter_invoice_type;
        $this->_params['ssFilter']['filter_option_vat'] = $ssFilter->filter_option_vat;
        $this->_params['ssFilter']['filter_invoiced'] = $ssFilter->filter_invoiced;
        $this->_params['ssFilter']['filter_no_charge'] = $ssFilter->filter_no_charge;
        $this->_params['ssFilter']['filter_status_shipped'] = $ssFilter->filter_status_shipped;
        $this->_params['ssFilter']['filter_fee_type'] = $ssFilter->filter_fee_type;
        $this->_params['ssFilter']['filter_warning_price'] = $ssFilter->filter_warning_price;
        $this->_params['ssFilter']['filter_return_status'] = $ssFilter->filter_return_status;

        // Thiết lập lại thông số phân trang
        $this->_paginator['itemCountPerPage'] = !empty($ssFilter->pagination_option) ? $ssFilter->pagination_option : $this->_paginator['itemCountPerPage'];
        $this->_paginator['currentPageNumber'] = $this->params()->fromRoute('page', 1);
        $this->_params['paginator'] = $this->_paginator;

        // Lấy dữ liệu post của form
        $this->_params['data'] = array_merge($this->getRequest()->getPost()->toArray(), $this->getRequest()->getFiles()->toArray());

        // Truyển dữ dữ liệu ra ngoài view
        $this->_viewModel['params'] = $this->_params;
        $this->_viewModel['curent_user'] = $this->_userInfo->getUserInfo();
    }

    // Tìm kiếm
    public function filterAction()
    {
        if ($this->getRequest()->isPost()) {
            $data = $this->_params['data'];

            $action = !empty($this->getRequest()->getPost('filter_action')) ? str_replace('-', '_', $this->getRequest()->getPost('filter_action')) : 'index';
            $ssFilter = new Container(__CLASS__ . $action);

            $ssFilter->pagination_option = intval($data['pagination_option']);
            $ssFilter->order_by = $data['order_by'];
            $ssFilter->order = $data['order'];
            $ssFilter->filter_keyword = $data['filter_keyword'];
            $ssFilter->filter_date_type = $data['filter_date_type'];
            $ssFilter->filter_date_begin = $data['filter_date_begin'];
            $ssFilter->filter_date_end = $data['filter_date_end'];
            $ssFilter->filter_date_type = $data['filter_date_type'];
            $ssFilter->filter_product = $data['filter_product'];
            $ssFilter->filter_status_type = $data['filter_status_type'];
            $ssFilter->filter_status = $data['filter_status'];
            $ssFilter->filter_state = $data['filter_state'];
            $ssFilter->filter_user = $data['filter_user'];
            $ssFilter->filter_delivery_id = $data['filter_delivery_id'];
            $ssFilter->filter_production_type_id = $data['filter_production_type_id'];
            $ssFilter->filter_action = $data['filter_action'];
            $ssFilter->filter_coincider = $data['filter_coincider'];
            $ssFilter->filter_unit_transport = $data['filter_unit_transport'];
            $ssFilter->filter_returned = $data['filter_returned'];
            $ssFilter->filter_send_ghtk = $data['filter_send_ghtk'];
            $ssFilter->filter_category = $data['filter_category'];
            $ssFilter->filter_product = $data['filter_product'];
            $ssFilter->filter_update_kov_false = $data['filter_update_kov_false'];
            $ssFilter->filter_shipper_id = $data['filter_shipper_id'];
            $ssFilter->filter_care_status = $data['filter_care_status'];
            $ssFilter->filter_marketer_status = $data['filter_marketer_status'];
            $ssFilter->filter_marketer_id = $data['filter_marketer_id'];
            $ssFilter->filter_inventory_id = $data['filter_inventory_id'];
            $ssFilter->filter_customer_id = $data['filter_customer_id'];
            $ssFilter->filter_invoice_type = $data['filter_invoice_type'];
            $ssFilter->filter_option_vat = $data['filter_option_vat'];
            $ssFilter->filter_invoiced = $data['filter_invoiced'];
            $ssFilter->filter_no_charge = $data['filter_no_charge'];
            $ssFilter->filter_status_shipped = $data['filter_status_shipped'];
            $ssFilter->filter_fee_type = $data['filter_fee_type'];
            $ssFilter->filter_warning_price = $data['filter_warning_price'];
            $ssFilter->filter_return_status = $data['filter_return_status'];

            $ssFilter->filter_sale_group = $data['filter_sale_group'];
            if (!empty($data['filter_sale_branch'])) {
                if ($ssFilter->filter_sale_branch != $data['filter_sale_branch']) {
                    $ssFilter->filter_sale_group = null;
                    $ssFilter->filter_sale_branch = $data['filter_sale_branch'];
                }
            } else {
                $ssFilter->filter_sale_group = null;
                $ssFilter->filter_sale_branch = $data['filter_sale_branch'];
            }

            if ($ssFilter['filter_date_type'] == 'date_debt') {
                if (empty($ssFilter->filter_date_begin)) {
                    $ssFilter->filter_date_begin = date('01/m/Y');
                    $ssFilter->filter_date_end = date('t/m/Y');
                }
            }

            if (empty($data['filter_status_type'])) {
                $ssFilter->filter_status = null;
            }
        }
        $action = str_replace('_', '-', $this->getRequest()->getPost('filter_action'));
        $this->goRoute(['action' => $action]);
    }

    // Danh sách đơn hàng sale
    public function indexAction()
    {
        $ssFilter = new Container(__CLASS__ . 'index');
        // Phân quyền view
        $curent_user = $this->_userInfo->getUserInfo();
        $permission_ids = explode(',', $curent_user['permission_ids']);
        if (!in_array(SYSTEM, $permission_ids) && !in_array(ADMIN, $permission_ids) && !in_array(MANAGER, $permission_ids)) {
            if (in_array(GDCN, $permission_ids) || in_array(SALEADMIN, $permission_ids)) {
                $this->_params['ssFilter']['filter_sale_branch'] = $curent_user['sale_branch_id'];
                $ssFilter->filter_sale_branch = $curent_user['sale_branch_id'];
            } elseif (in_array(GROUP_SALES_LEADER, $permission_ids)) {
                $this->_params['ssFilter']['filter_sale_branch'] = $curent_user['sale_branch_id'];
                $this->_params['ssFilter']['filter_sale_group'] = $curent_user['sale_group_id'];
                $ssFilter->filter_sale_branch = $curent_user['sale_branch_id'];
                $ssFilter->filter_sale_group = $curent_user['filter_sale_group'];
            } elseif (in_array(REDUCE_VIETTEL, $permission_ids)) {
                $this->_params['ssFilter']['filter_unit_transport'] = 'viettel';
                $ssFilter->filter_unit_transport = 'viettel';
            }elseif (in_array(ACCOUNTING, $permission_ids)) {
                if (!empty($curent_user['inventory_id'])) {
                    $this->_params['ssFilter']['filter_inventory_id'] = $curent_user['inventory_id'];
                }
            } else {
                $this->_params['ssFilter']['filter_user'] = $curent_user['id'];
            }
        }
        else{
            if (in_array(ACCOUNTING, $permission_ids)) {
                if (!empty($curent_user['inventory_id'])) {
                    $this->_params['ssFilter']['filter_inventory_id'] = $curent_user['inventory_id'];
                }
            }
        }

        $myForm = new \Admin\Form\Search\Contract($this, $this->_params);
        $this->_params['ssFilter']['filter_status_type'] = 'ghtk_status';
        $myForm->setData($this->_params['ssFilter']);
        $user_branch = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->getItem(['id' => $this->_params['ssFilter']['filter_sale_branch']]);

        $this->_viewModel['myForm'] = $myForm;
        $this->_viewModel['items'] = $this->getTable()->listItem($this->_params, array('task' => 'list-item'));
        $this->_viewModel['count'] = $this->getTable()->countItem($this->_params, array('task' => 'list-item'));
        $this->_viewModel['user'] = $this->getServiceLocator()->get('Admin\Model\UserTable')->listItem(null, array('task' => 'cache'));
        $this->_viewModel['sale_group'] = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'lists-group')), array('task' => 'cache'));
        $this->_viewModel['sale_branch'] = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sale-branch')), array('task' => 'cache'));
        $this->_viewModel['location_city'] = $this->getServiceLocator()->get('Admin\Model\LocationsTable')->listItem(array('level' => 1), array('task' => 'cache'));
        $this->_viewModel['location_district'] = $this->getServiceLocator()->get('Admin\Model\LocationsTable')->listItem(array('level' => 2), array('task' => 'cache'));
        $this->_viewModel['location_town'] = $this->getServiceLocator()->get('Admin\Model\LocationsTable')->listItem(array('level' => 3), array('task' => 'cache'));
        $this->_viewModel['shippers'] = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'shipper')), array('task' => 'cache'));
        $this->_viewModel['viettelKeyList'] = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'viettel-key', 'key_ghtk_ids' => explode(',', $user_branch['key_viettel_ids']))), array('task' => 'list-all'));
        $this->_viewModel['ghtkKeyList'] = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'ghtk-key', 'key_ghtk_ids' => explode(',', $user_branch['key_ghtk_ids']))), array('task' => 'list-all'));
        $this->_viewModel['ghnKeyList'] = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'ghn-key', 'key_ghn_ids' => explode(',', $user_branch['key_ghn_ids']))), array('task' => 'list-all'));
//        $this->_viewModel['viettelKeyList'] = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'viettel-key')), array('task' => 'list-all'));
//        $this->_viewModel['ghtkKeyList'] = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'ghtk-key')), array('task' => 'list-all'));
//        $this->_viewModel['ghnKeyList'] = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'ghn-key')), array('task' => 'list-all'));

        $this->_viewModel['status_check'] = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'ghtk-status')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
        $this->_viewModel['status_check_ghn'] = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'ghn-status')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
        $this->_viewModel['status_check_vtp'] = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'viettel-status')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
        $this->_viewModel['status_accounting'] = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'status-acounting')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
        $this->_viewModel['status_sales'] = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'status')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
        $this->_viewModel['order_status'] = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'orders-state')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
        $this->_viewModel['fee_type'] = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'fee-type')), array('task' => 'cache-alias'));
        $this->_viewModel['fee_type_list'] = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'fee-type')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
        $this->_viewModel['caption'] = 'Danh sách - ' . $this->caption;

        return new ViewModel($this->_viewModel);
    }

    // Thêm mới đơn hàng theo sản phẩm mới
    public function addKovAction()
    {
        $this->_params['userInfo'] = $this->_userInfo->getUserInfo();
        $number = new \ZendX\Functions\Number();
        $myForm = new \Admin\Form\Contract($this, $this->_params);
        $connection = $this->getConnection();
        $customer_id = $this->params('id');

        $contact_item = $this->getServiceLocator()->get('Admin\Model\ContactTable')->getItem(array('id' => $this->params('id')));
        if (empty($contact_item)) {
            return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'lock', 'type' => 'not-found'));
        }

        if ($this->getRequest()->isPost()) {
            unset($this->_params['data']['filter_products_type']);
            unset($this->_params['data']['filter_keyword']);

            $myForm->setInputFilter(new \Admin\Filter\Contract(array('data' => $this->_params['data'], 'route' => $this->_params['route'])));
            $myForm->setData($this->_params['data']);
            $controlAction = $this->_params['data']['control-action'];
            $productList = $this->_params['data']['contract_product'];


            if ($myForm->isValid()) {
                $contract_product = $this->_params['data']['contract_product'];
                $check_emty_data = !empty($contract_product) ? true : false;

                for ($i = 0; $i < count($contract_product['product_id']); $i++) {
                    if (
                        trim($contract_product['product_id'][$i]) == "" ||
                        trim($contract_product['car_year'][$i]) == "" ||
                        trim($contract_product['weight'][$i]) == "" ||
                        (int)trim($contract_product['length'][$i]) == 0 ||
                        (int)trim($contract_product['width'][$i]) == 0 ||
                        (int)trim($contract_product['height'][$i]) == 0 ||
                        trim($contract_product['price'][$i]) == "" ||
                        (int)trim($contract_product['numbers'][$i]) == 0
                    ) $check_emty_data = false;
                }

                $warning_price = 0;
                if ($check_emty_data) {
                    $products_detail = array();
                    $total_number_product = 0;
                    $cost_price_total = 0;
                    $products_price_total = 0;
                    $cost_bh_total = 0;
                    for ($i = 0; $i < count($contract_product['product_id']); $i++) {
                        if (!empty($contract_product['product_id'][$i])) {
                            $products_detail[$i]['full_name'] = $contract_product['full_name'][$i]; // Tên đầy đủ
                            $products_detail[$i]['product_id'] = $contract_product['product_id'][$i]; // id sản phẩm
                            $products_detail[$i]['code'] = $contract_product['code'][$i];// mã sản phẩm
                            $products_detail[$i]['numbers'] = $number->formatToData($contract_product['numbers'][$i]); // số lượng của đơn hàng
                            $products_detail[$i]['price'] = $number->formatToData($contract_product['price'][$i]); // giá bán
                            $products_detail[$i]['total'] = $number->formatToData($contract_product['total'][$i]); // tổng tiền (chính là cột thành tiền)
                            $products_detail[$i]['cost'] = $number->formatToData($contract_product['cost'][$i]); // giá vốn kov
                            $products_detail[$i]['cost_bh'] = $number->formatToData($contract_product['cost_bh'][$i]); // giá vốn bán hàng
                            $products_detail[$i]['total_cost'] = $number->formatToData($contract_product['cost'][$i]) * $number->formatToData($contract_product['numbers'][$i]); // Tổng giá vốn
                            $products_detail[$i]['car_year'] = $contract_product['car_year'][$i]; // Tên xe năm sản xuất
                            $products_detail[$i]['weight'] = $contract_product['weight'][$i]; // Khối lượng 1 gói hàng (kg)
                            $products_detail[$i]['categoryId'] = $contract_product['categoryId'][$i]; // nhóm hàng
                            $products_detail[$i]['categoryName'] = $contract_product['categoryName'][$i]; // Tên nhóm hàng
                            $products_detail[$i]['length'] = $contract_product['length'][$i]; // Chiều dài
                            $products_detail[$i]['width'] = $contract_product['width'][$i]; // Chiều rộng
                            $products_detail[$i]['height'] = $contract_product['height'][$i]; // Chiều cao

                            $total_number_product += $number->formatToData($contract_product['numbers'][$i]);
                            $cost_price_total += ($number->formatToData($contract_product['numbers'][$i]) * $number->formatToData($contract_product['cost'][$i]));
                            $cost_bh_total += ($number->formatToData($contract_product['numbers'][$i]) * $number->formatToData($contract_product['cost_bh'][$i]));
                            $products_price_total += ($number->formatToData($contract_product['numbers'][$i]) * $number->formatToData($contract_product['price'][$i]));

                            $products_item = $this->getServiceLocator()->get('Admin\Model\ProductsPriceTable')->getItem(array('products_id' => $contract_product['product_id'][$i], 'customer_type_id' => $contact_item['customer_type_id']), array('task' => 'filter'));
                            if ($products_item->price != $number->formatToData($contract_product['price'][$i])) {
                                $warning_price = 1;
                            }
                        }
                    }

                    $this->_params['data']['cost_price_total'] = $cost_price_total;
                    $this->_params['data']['cost_bh_total'] = $cost_bh_total;
                    $this->_params['data']['total_number_product'] = $total_number_product;
                    $this->_params['data']['total_product'] = count($products_detail);
                    $this->_params['data']['contract_product'] = $products_detail;
                    $this->_params['data']['customer_type_id'] = $contact_item['customer_type_id'];
                    $this->_params['data']['state'] = NEW_STATUS;
                    $this->_params['data']['warning_price'] = $warning_price;

                    $this->_params['item'] = $contact_item;

                    ##### begin #####
                    $connection->beginTransaction();

                    # tạo đơn hàng
                    $contract_id = $this->getTable()->saveItem($this->_params, array('task' => 'add-kov-item'));

                    // Thêm chi tiết sản phẩm đơn hàng
                    foreach ($products_detail as $arraydata) {
                        $this->getServiceLocator()->get('Admin\Model\ContractDetailTable')->saveItem(array('data' => $arraydata, 'contract_id' => $contract_id), array('task' => 'add-item'));
                    }
                    # tạo phiếu thu cho khách hàng
                    $count_debt = $this->getServiceLocator()->get('Admin\Model\CustomerDebtTable')->countItem(array('ssFilter' => array('filter_customer_id' => $customer_id)), array('task' => 'list-item'));
                    if ($count_debt > 0) {
                        $paginator = array(
                            'currentPageNumber' => 1,
                            'itemCountPerPage' => 1
                        );
                        $list_debt = $this->getServiceLocator()->get('Admin\Model\CustomerDebtTable')->listItem(array('ssFilter' => array('filter_customer_id' => $customer_id), 'paginator' => $paginator), array('task' => 'list-item'));
                        $list_debt = $list_debt->toArray();
                        $ucdebt = $list_debt[0];
                        $old_debt = $ucdebt['new_debt'];
                    } else {
                        $old_debt = $contact_item['amount_owed'];
                    }

                    $discount = $number->formatToData($this->_params['data']['discount']);
                    $paid_cash = $number->formatToData($this->_params['data']['paid_cash']);
                    $paid_transfer = $number->formatToData($this->_params['data']['paid_transfer']);
                    $fee_other = $number->formatToData($this->_params['data']['fee_other']);

//                    $price_total    = $number->formatToData($this->_params['data']['price_total']);
                    $price_total = $products_price_total + $fee_other;
                    $new_debt = $old_debt - ($discount + $paid_cash + $paid_transfer - $price_total);
                    $data_debt = array(
                        'customer_id' => $customer_id,
                        'type' => KMH,
                        'orders_id' => $contract_id,
                        'inventory_id' => $this->_params['data']['inventory_id'],
                        'price_total' => -$price_total,
                        'discount' => $discount,
                        'paid_cash' => $paid_cash,
                        'paid_transfer' => $paid_transfer,
                        'old_debt' => $old_debt,
                        'new_debt' => $new_debt,
                        'state' => NEW_STATUS,
                        'category' => CATEGORY_KMH,
                    );
                    $this->getServiceLocator()->get('Admin\Model\CustomerDebtTable')->saveItem(array('data' => $data_debt), array('task' => 'add-item'));

                    # tăng tổng số đơn và tổng doanh số cho khách hàng
                    $arrParamContact['data']['id'] = $contact_item['id'];
                    $arrParamContact['data']['contract_total'] = $contact_item['contract_total'] + 1;
                    $arrParamContact['data']['contract_number'] = $contact_item['contract_total'] + 1;
                    $arrParamContact['data']['contract_price_total'] = $contact_item['contract_price_total'] + $number->formatToData($price_total);
                    $this->getServiceLocator()->get('Admin\Model\ContactTable')->saveItem($arrParamContact, array('task' => 'edit-item'));

                    $connection->commit();
                    ##### end #####

                    $this->flashMessenger()->addSuccessMessage('Dữ liệu đã được cập nhật thành công');


                    if ($controlAction == 'save-new') {
                        $this->goRoute(array('action' => 'add-kov'));
                    } else if ($controlAction == 'save') {
                        $this->goRoute(array('action' => 'detail', 'id' => $contract_id));
                    } else {
                        $this->goRoute();
                    }
                } else {
                    $this->_viewModel['check_product_id'] = 'Cần nhập đầy đủ thông tin của sản phẩm';
                    $this->_viewModel['productList'] = $this->_params['data']['contract_product'];
                    $this->_viewModel['data'] = $this->_params['data'];
                }
            } else {
                $this->_viewModel['productList'] = $productList;
                $this->_viewModel['data'] = $this->_params['data'];
            }
        } else {
            $this->_viewModel['contactPhone'] = $contact_item['phone'];
            $this->_viewModel['contactId'] = $contact_item['id'];
        }

        $this->_viewModel['customer_type_id'] = $contact_item['customer_type_id'];
        $this->_viewModel['products_type'] = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\ProductsTypeTable')->listItem(null, array('task' => 'cache')), array('key' => 'id', 'value' => 'name'));
        $this->_viewModel['myForm'] = $myForm;
        $this->_viewModel['caption'] = 'Thêm mới - ' . $this->caption;
        return new ViewModel($this->_viewModel);
    }

    // Xem chi tiết Đơn hàng
    public function detailAction()
    {
        $id = $this->params('id');
        if ($id) {
            $connection = $this->getConnection();
            $item = $this->getTable()->getItem(array('id' => $id));
            $debt_item = $this->getServiceLocator()->get('Admin\Model\CustomerDebtTable')->getItem(array('orders_id' => $id), array('task' => 'type-id'));
        } else {
            return $this->redirect()->toRoute('routeAdmin/default', array('controller' => 'notice', 'action' => 'not-found'));
        }
        $permission_ids = explode(',', $this->_userInfo->getUserInfo('permission_ids'));
        $uid = $this->_userInfo->getUserInfo('id');

        if ($this->getRequest()->isPost()) {
            $control_action = $this->_params['data']['control-action'];
            if ($control_action == PROCESSING_STATUS) {
                if ($item['state'] == NEW_STATUS) {
                    $connection->beginTransaction();
                    $this->getTable()->saveItem(array('data' => array('id' => $id, 'state' => PROCESSING_STATUS)), array('task' => 'update-state'));

                    # cập nhật trạng thái phiếu thu
                    $debt_item_old = $this->getServiceLocator()->get('Admin\Model\CustomerDebtTable')->getItem(array('orders_id' => $id), array('task' => 'type-id'));
                    $data_debt = array(
                        'id' => $debt_item_old->id,
                        'state' => PROCESSING_STATUS,
                    );
                    $this->getServiceLocator()->get('Admin\Model\CustomerDebtTable')->saveItem(array('data' => $data_debt, 'item' => $debt_item_old), array('task' => 'edit-item'));

                    $connection->commit();
                    $this->flashMessenger()->addSuccessMessage('Đơn hàng chuyển sang trạng thái "ĐANG XỬ LÝ"');
                } else {
                    $this->flashMessenger()->addErrorMessage('Chỉ có thể XỬ LÝ đơn hàng khi đơn hàng ở trạng thái phiếu tạm!');
                }
            }
            if ($control_action == CANCEL_STATUS) {
                if (($item['state'] == NEW_STATUS && $item['created_by'] == $uid) || ($item['state'] == NEW_STATUS && (in_array(SYSTEM, $permission_ids) || in_array(ADMIN, $permission_ids)))) {
                    ##### begin #####
                    $connection->beginTransaction();
                    # cập nhật trạng thái hủy cho đơn hàng.
                    $this->getTable()->saveItem(array('data' => array('id' => $id, 'state' => CANCEL_STATUS)), array('task' => 'update-state'));

                    # Sửa phiếu thu chi khách hàng
                    $debt_item_old = $this->getServiceLocator()->get('Admin\Model\CustomerDebtTable')->getItem(array('orders_id' => $id), array('task' => 'type-id'));
                    $data_debt = array(
                        'id' => $debt_item_old->id,
                        'price_total' => 0,
                        'discount' => 0,
                        'paid_cash' => 0,
                        'paid_transfer' => 0,
                        'new_debt' => $debt_item_old->old_debt,
                        'state' => CANCEL_STATUS,
                    );
                    $this->getServiceLocator()->get('Admin\Model\CustomerDebtTable')->saveItem(array('data' => $data_debt, 'item' => $debt_item_old), array('task' => 'edit-item'));

                    $connection->commit();
                    $this->flashMessenger()->addSuccessMessage('Hủy đơn hàng thành công!');
                } else {
                    $this->flashMessenger()->addErrorMessage('Chỉ có thể Hủy đơn hàng khi đơn hàng ở trạng thái phiếu tạm!');
                }
            }
            if ($control_action == COMPLETE_STATUS) {
                if ((($item['state'] == DELIVERING_STATUS) && $item['created_by'] == $uid) || in_array(SYSTEM, $permission_ids) || in_array(ADMIN, $permission_ids)) {
                    ##### begin #####
                    $connection->beginTransaction();
                    # cập nhật trạng thái hoàn thành cho đơn hàng.
                    $this->getTable()->saveItem(array('data' => array('id' => $id, 'state' => COMPLETE_STATUS)), array('task' => 'update-state'));

//                    # cập nhật tồn kho cho sản phẩm.
//                    $products_detail = $this->getServiceLocator()->get('Admin\Model\ContractDetailTable')->listItem(array('contract_id' => $id), array('task' => 'list-ajax'));
//                    foreach ($products_detail as $detail_item) {
//                        $inventory = $this->getServiceLocator()->get('Admin\Model\ProductsInventoryTable')->getItem(array('products_id' => $detail_item->product_id, 'warehouse_id' => $item['inventory_id']), array('task' => 'filter'));
//                        $quantity_new = $inventory->quantity - $detail_item->numbers;
//                        if ($quantity_new < 0) {
//                            $this->flashMessenger()->addErrorMessage('Số lượng sản phẩm "' . $inventory->products_name . '" trong kho "' . $inventory->warehouse_name . '" không đủ!');
//                            $this->goRoute(array('action' => 'detail', 'id' => $id));
//                            return false;
//                        }
//
//                        $this->getServiceLocator()->get('Admin\Model\ProductsInventoryTable')->saveItem(array('data' => array('quantity' => $quantity_new, 'id' => $inventory->id)), array('task' => 'edit-item'));
//                    }

                    # Sửa phiếu thu chi khách hàng
                    $debt_item_old = $this->getServiceLocator()->get('Admin\Model\CustomerDebtTable')->getItem(array('orders_id' => $id), array('task' => 'type-id'));
                    $data_debt = array(
                        'id' => $debt_item_old->id,
                        'state' => COMPLETE_STATUS,
                    );
                    $this->getServiceLocator()->get('Admin\Model\CustomerDebtTable')->saveItem(array('data' => $data_debt, 'item' => $debt_item_old), array('task' => 'edit-item'));

                    $connection->commit();
                } else {
                    $this->flashMessenger()->addErrorMessage('Bạn không thể hoàn thành đơn hàng!');
                }
            }
            if ($control_action == RETURN_STATUS) {
                if ($item['return_status'] == 0 && ($item['state'] == DELIVERING_STATUS || $item['state'] == COMPLETE_STATUS) && (in_array(SYSTEM, $permission_ids) || in_array(ADMIN, $permission_ids) || in_array(ACCOUNTING, $permission_ids))) {
                    ##### begin #####
                    $connection->beginTransaction();
                    # cập nhật trạng thái hoàn cho đơn hàng.
                    $this->getTable()->saveItem(array('data' => array('id' => $id, 'state' => RETURN_STATUS)), array('task' => 'update-state'));
                    $this->getTable()->saveItem(array('data' => array('id' => $id)), array('task' => 'update-date-return'));

                    # cập nhật tồn kho cho sản phẩm.
                    $products_detail = $this->getServiceLocator()->get('Admin\Model\ContractDetailTable')->listItem(array('contract_id' => $id), array('task' => 'list-ajax'));
                    foreach ($products_detail as $detail_item) {
                        $inventory = $this->getServiceLocator()->get('Admin\Model\ProductsInventoryTable')->getItem(array('products_id' => $detail_item->product_id, 'warehouse_id' => $item['inventory_id']), array('task' => 'filter'));
                        $quantity_new = $inventory->quantity + $detail_item->numbers;
                        $this->getServiceLocator()->get('Admin\Model\ProductsInventoryTable')->saveItem(array('data' => array('quantity' => $quantity_new, 'id' => $inventory->id)), array('task' => 'edit-item'));
                    }

                    # Sửa phiếu thu chi khách hàng
                    $debt_item_old = $this->getServiceLocator()->get('Admin\Model\CustomerDebtTable')->getItem(array('orders_id' => $id), array('task' => 'type-id'));

                    $paid_cash = $item['paid_cash'];
                    $paid_transfer = $item['paid_transfer'];

                    $discount = 0;
                    $price_total = 0;
                    $new_debt = $debt_item_old->old_debt - ($discount + $paid_cash + $paid_transfer - $price_total);

                    $data_debt = array(
                        'id' => $debt_item_old->id,
                        'price_total' => $price_total,
                        'discount' => $discount,
                        'paid_cash' => $paid_cash,
                        'paid_transfer' => $paid_transfer,
                        'new_debt' => $new_debt,
                        'state' => RETURN_STATUS,
                    );

                    $this->getServiceLocator()->get('Admin\Model\CustomerDebtTable')->saveItem(array('data' => $data_debt, 'item' => $debt_item_old), array('task' => 'edit-item'));

                    $connection->commit();
                }
                else {
                    $this->flashMessenger()->addErrorMessage('Bạn không thể hoàn thành đơn hàng! đơn hàng phải ở trạng thái Đang giao hàng/Hoàn thành và chưa có hàng trả lại 1 phần mới có thể hoàn hàng.');
                }
            }

            $item = $this->getTable()->getItem(array('id' => $id));

        }

        $this->_viewModel['item'] = $item;
        $this->_viewModel['permission_ids'] = $permission_ids;
        $this->_viewModel['uid'] = $uid;
        $this->_viewModel['debt_item'] = $debt_item;
        $this->_viewModel['contact'] = $this->getServiceLocator()->get('Admin\Model\ContactTable')->getItem(array('id' => $item['contact_id']));
        $this->_viewModel['user'] = $this->getServiceLocator()->get('Admin\Model\UserTable')->listItem(null, array('task' => 'cache'));
        $this->_viewModel['customer_type'] = $this->getServiceLocator()->get('Admin\Model\CustomerTypeTable')->listItem(null, array('task' => 'cache'));
        $this->_viewModel['warehouse'] = $this->getServiceLocator()->get('Admin\Model\WarehouseTable')->listItem(null, array('task' => 'cache'));
        $this->_viewModel['sale_group'] = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'lists-group')), array('task' => 'cache'));
        $this->_viewModel['sale_branch'] = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sale-branch')), array('task' => 'cache'));
        $this->_viewModel['location_city'] = $this->getServiceLocator()->get('Admin\Model\LocationsTable')->listItem(array('level' => 1), array('task' => 'cache'));
        $this->_viewModel['location_district'] = $this->getServiceLocator()->get('Admin\Model\LocationsTable')->listItem(array('level' => 2), array('task' => 'cache'));
        $this->_viewModel['location_town'] = $this->getServiceLocator()->get('Admin\Model\LocationsTable')->listItem(array('level' => 3), array('task' => 'cache'));
        $this->_viewModel['sex'] = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sex')), array('task' => 'cache-alias'));
        $this->_viewModel['fee_other_type'] = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'fee-other-type')), array('task' => 'cache-alias'));
        $this->_viewModel['status'] = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'status')), array('task' => 'cache'));
        $this->_viewModel['invoice_type'] = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'invoice-type')), array('task' => 'cache-alias'));
        $this->_viewModel['fee_type'] = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'fee-type')), array('task' => 'cache-alias'));
        $this->_viewModel['order_status'] = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'orders-state')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
        $this->_viewModel['production_type'] = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'production-type')), array('task' => 'cache')), array('key' => 'id', 'value' => 'object'));
        $this->_viewModel['caption'] = 'Chi tiết - ' . $this->caption . ' - ' . $item['code'];
        $viewModel = new ViewModel($this->_viewModel);
        return $viewModel;
    }

    public function editKovAction()
    {
        $userInfo = $this->_userInfo->getUserInfo();
        $this->_params['userInfo'] = $userInfo;
        $number = new \ZendX\Functions\Number();
        $dateFormat = new \ZendX\Functions\Date();
        $myForm = new \Admin\Form\Contract($this, $this->_params);
        $connection = $this->getConnection();
        $id = $this->params('id');
        $permission_ids = explode(',', $userInfo['permission_ids']);

        if (!empty($id)) {
            $contract = $this->getServiceLocator()->get('Admin\Model\ContractTable')->getItem(array('id' => $id), array('task' => 'join-debt'));
            # với những đơn hàng đã xuất hóa đơn đã thêm phiếu xuất hàng vat thì không thể sửa không sẽ mất
            if ($contract['invoiced'] == 1) {
                $this->flashMessenger()->addErrorMessage('Đơn hàng đã xuất hóa đơn bạn không thể sửa');
                $this->goRoute(array('action' => 'detail', 'id' => $id));
                return false;
            }
            if ($contract['return_status'] == 1) {
                $this->flashMessenger()->addErrorMessage('Đơn hàng có hàng trả lại bạn không thể sửa');
                $this->goRoute(array('action' => 'detail', 'id' => $id));
                return false;
            }
            $state_desc = array(COMPLETE_STATUS => 'HOÀN THÀNH', CANCEL_STATUS => 'HỦY', RETURN_STATUS => 'HOÀN ĐƠN', DELIVERING_STATUS => 'ĐANG GIAO HÀNG');
            if (in_array($contract['state'], array(COMPLETE_STATUS, CANCEL_STATUS, RETURN_STATUS, DELIVERING_STATUS)) && !in_array(SYSTEM, $permission_ids)) {
//            if (in_array($contract['state'], array(COMPLETE_STATUS, CANCEL_STATUS, RETURN_STATUS, DELIVERING_STATUS))) {
                $state_text = $state_desc[$contract['state']];
                $this->flashMessenger()->addErrorMessage('Đơn hàng đã ở trạng thái "' . $state_text . '" không thể cập nhật dữ liệu!');
                $this->goRoute(array('action' => 'detail', 'id' => $id));
                return false;
            } else {
                if ($contract['created_by'] != $userInfo['id'] && !in_array(SYSTEM, $permission_ids) && !in_array(ADMIN, $permission_ids)) {
                    $this->flashMessenger()->addErrorMessage('Bạn không có quyền sửa đơn hàng của người khác');
                    $this->goRoute(array('action' => 'detail', 'id' => $id));
                    return false;
                }
            }

            $contract_options = !empty($contract['options']) ? unserialize($contract['options']) : array();
            $contract['date'] = $dateFormat->formatToView($contract['date']);
            $contract = array_merge($contract, $contract_options);
            $contract['amount_owed'] = $contract['old_debt'];

            $myForm->setData($contract);
            $this->_viewModel['contract'] = $contract;
            $this->_viewModel['option_product'] = $contract_options['product'];
            if ($contract['lock'] == 1) {
                return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'lock', 'type' => 'not-found'));
            }
        } else {
            return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'not-found', 'type' => 'not-found'));
        }

        $customer_id = $contract['contact_id'];
        $contact_item = $this->getServiceLocator()->get('Admin\Model\ContactTable')->getItem(array('id' => $contract['contact_id']));
        if (empty($contact_item)) {
            return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'lock', 'type' => 'not-found'));
        }

        if ($this->getRequest()->isPost()) {
            unset($this->_params['data']['filter_products_type']);
            unset($this->_params['data']['filter_keyword']);

            $myForm->setInputFilter(new \Admin\Filter\Contract(array('data' => $this->_params['data'], 'route' => $this->_params['route'])));
            $myForm->setData($this->_params['data']);
            $controlAction = $this->_params['data']['control-action'];
            $productList = $this->_params['data']['contract_product'];


            if ($myForm->isValid()) {
                $contract_product = $this->_params['data']['contract_product'];
                $check_emty_data = !empty($contract_product) ? true : false;

                for ($i = 0; $i < count($contract_product['product_id']); $i++) {
                    if (
                        trim($contract_product['product_id'][$i]) == "" ||
                        trim($contract_product['car_year'][$i]) == "" ||
                        trim($contract_product['weight'][$i]) == "" ||
                        (int)trim($contract_product['length'][$i]) == 0 ||
                        (int)trim($contract_product['width'][$i]) == 0 ||
                        (int)trim($contract_product['height'][$i]) == 0 ||
                        trim($contract_product['price'][$i]) == "" ||
                        (int)trim($contract_product['numbers'][$i]) == 0
                    ) $check_emty_data = false;
                }

                $warning_price = 0;
                if ($check_emty_data) {
                    $products_detail = array();
                    $total_number_product = 0;
                    $cost_price_total = 0;
                    $products_price_total = 0;
                    $cost_bh_total = 0;
                    for ($i = 0; $i < count($contract_product['product_id']); $i++) {
                        if (!empty($contract_product['product_id'][$i])) {
                            $products_detail[$i]['full_name'] = $contract_product['full_name'][$i]; // Tên đầy đủ
                            $products_detail[$i]['product_id'] = $contract_product['product_id'][$i]; // id sản phẩm
                            $products_detail[$i]['code'] = $contract_product['code'][$i];// mã sản phẩm
                            $products_detail[$i]['numbers'] = $number->formatToData($contract_product['numbers'][$i]); // số lượng của đơn hàng
                            $products_detail[$i]['price'] = $number->formatToData($contract_product['price'][$i]); // giá bán
                            $products_detail[$i]['total'] = $number->formatToData($contract_product['total'][$i]); // tổng tiền (chính là cột thành tiền)
                            $products_detail[$i]['cost'] = $number->formatToData($contract_product['cost'][$i]); // giá vốn kov
                            $products_detail[$i]['cost_bh'] = $number->formatToData($contract_product['cost_bh'][$i]); // giá vốn bh
                            $products_detail[$i]['total_cost'] = $number->formatToData($contract_product['cost'][$i]) * $number->formatToData($contract_product['numbers'][$i]); // Tổng giá vốn
                            $products_detail[$i]['car_year'] = $contract_product['car_year'][$i]; // Tên xe năm sản xuất
                            $products_detail[$i]['weight'] = $contract_product['weight'][$i]; // Khối lượng 1 gói hàng (kg)
                            $products_detail[$i]['categoryId'] = $contract_product['categoryId'][$i]; // nhóm hàng
                            $products_detail[$i]['categoryName'] = $contract_product['categoryName'][$i]; // Tên nhóm hàng
                            $products_detail[$i]['length'] = $contract_product['length'][$i]; // Chiều dài
                            $products_detail[$i]['width'] = $contract_product['width'][$i]; // Chiều rộng
                            $products_detail[$i]['height'] = $contract_product['height'][$i]; // Chiều cao

                            $total_number_product += $number->formatToData($contract_product['numbers'][$i]);
                            $cost_price_total += ($number->formatToData($contract_product['numbers'][$i]) * $number->formatToData($contract_product['cost'][$i]));
                            $cost_bh_total += ($number->formatToData($contract_product['numbers'][$i]) * $number->formatToData($contract_product['cost_bh'][$i]));
                            $products_price_total += ($number->formatToData($contract_product['numbers'][$i]) * $number->formatToData($contract_product['price'][$i]));

                            $products_item = $this->getServiceLocator()->get('Admin\Model\ProductsPriceTable')->getItem(array('products_id' => $contract_product['product_id'][$i], 'customer_type_id' => $contact_item['customer_type_id']), array('task' => 'filter'));
                            if ($products_item->price != $number->formatToData($contract_product['price'][$i])) {
                                $warning_price = 1;
                            }
                        }
                    }

                    $this->_params['data']['cost_price_total'] = $cost_price_total;
                    $this->_params['data']['cost_bh_total'] = $cost_bh_total;
                    $this->_params['data']['total_number_product'] = $total_number_product;
                    $this->_params['data']['total_product'] = count($products_detail);
                    $this->_params['data']['contract_product'] = $products_detail;
                    $this->_params['data']['state'] = NEW_STATUS;
                    $this->_params['data']['customer_type_id'] = $contact_item['customer_type_id'];
                    $this->_params['data']['warning_price'] = $warning_price;

                    $this->_params['item'] = $contact_item;

                    ##### begin #####
                    $connection->beginTransaction();

                    # Cập nhật đơn hàng
                    $contract_id = $this->getTable()->saveItem($this->_params, array('task' => 'edit-kov-item'));
                    # Xóa chi tiết đơn hàng cũ
                    $this->getServiceLocator()->get('Admin\Model\ContractDetailTable')->saveItem(array('contract_id' => $id), array('task' => 'delete_product_by_contract_id'));
                    // Thêm chi tiết sản phẩm đơn hàng
                    foreach ($products_detail as $arraydata) {
                        $this->getServiceLocator()->get('Admin\Model\ContractDetailTable')->saveItem(array('data' => $arraydata, 'contract_id' => $contract_id), array('task' => 'add-item'));
                    }
                    # Sửa phiếu thu chi khách hàng
                    $debt_item_old = $this->getServiceLocator()->get('Admin\Model\CustomerDebtTable')->getItem(array('orders_id' => $id), array('task' => 'type-id'));
                    $value_old = $debt_item_old->price_total + $debt_item_old->discount + $debt_item_old->paid_cash + $debt_item_old->paid_transfer;

                    $discount = $number->formatToData($this->_params['data']['discount']);
                    $paid_cash = $number->formatToData($this->_params['data']['paid_cash']);
                    $paid_transfer = $number->formatToData($this->_params['data']['paid_transfer']);

                    $price_reduce_sale = $number->formatToData($contract['price_reduce_sale']); # giảm trừ doanh thu

                    $fee_other = $number->formatToData($this->_params['data']['fee_other']);

                    $price_total = $products_price_total + $fee_other - $price_reduce_sale;
                    $new_debt = $debt_item_old->old_debt - ($discount + $paid_cash + $paid_transfer - $price_total);
                    $data_debt = array(
                        'id' => $debt_item_old->id,
                        'inventory_id' => $this->_params['data']['inventory_id'],
                        'price_total' => -$price_total,
                        'discount' => $discount,
                        'paid_cash' => $paid_cash,
                        'paid_transfer' => $paid_transfer,
                        'new_debt' => $new_debt,
                    );
                    $this->getServiceLocator()->get('Admin\Model\CustomerDebtTable')->saveItem(array('data' => $data_debt, 'item' => $debt_item_old), array('task' => 'edit-item'));

                    # cập nhật tổng doanh số cho khách hàng
                    $arrParamContact['data']['id'] = $contact_item['id'];
                    $arrParamContact['data']['contract_price_total'] = $contact_item['contract_price_total'] - ($contract['price_total'] + $contract['fee_other']) + $number->formatToData($price_total);
                    $this->getServiceLocator()->get('Admin\Model\ContactTable')->saveItem($arrParamContact, array('task' => 'edit-item'));

                    $connection->commit();
                    ##### end #####

                    $this->flashMessenger()->addSuccessMessage('Dữ liệu đã được cập nhật thành công');


                    if ($controlAction == 'save-new') {
                        $this->goRoute(array('action' => 'add-kov'));
                    } else if ($controlAction == 'save') {
                        $this->goRoute(array('action' => 'detail', 'id' => $id));
                    } else {
                        $this->goRoute();
                    }
                } else {
                    $this->_viewModel['check_product_id'] = 'Cần nhập đầy đủ thông tin của sản phẩm';
                    $this->_viewModel['productList'] = $this->_params['data']['contract_product'];
                    $this->_viewModel['data'] = $this->_params['data'];
                }
            } else {
                $this->_viewModel['productList'] = $productList;
                $this->_viewModel['data'] = $this->_params['data'];
            }
        }

        $this->_viewModel['customer_type_id'] = $contact_item['customer_type_id'];
        $this->_viewModel['products_type'] = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\ProductsTypeTable')->listItem(null, array('task' => 'cache')), array('key' => 'id', 'value' => 'name'));
        $this->_viewModel['myForm'] = $myForm;
        $this->_viewModel['caption'] = 'Cập nhật - ' . $this->caption;
        return new ViewModel($this->_viewModel);
    }

    public function printMultiAction()
    {
        $ids = !empty($this->_params['data']['cid']) ? $this->_params['data']['cid'] : [$this->params('id')];
        $items = $this->getServiceLocator()->get('Admin\Model\ContractTable')->listItem(array('ids' => $ids), array('task' => 'list-print-multi'));
        $items = $items->toArray();
        foreach ($items as $itm) {
            $dt['data']['id'] = $itm['id'];
            $dt['data']['status_id'] = DANG_DONG_GOI;
            $this->getServiceLocator()->get('Admin\Model\ContractTable')->updateItem($dt, array('task' => 'update-status'));
            if (!in_array($itm['state'], array(COMPLETE_STATUS, CANCEL_STATUS))) {
                $this->getTable()->saveItem(array('data' => array('id' => $itm['id'], 'state' => PROCESSING_STATUS)), array('task' => 'update-state'));
                $debt_item_old = $this->getServiceLocator()->get('Admin\Model\CustomerDebtTable')->getItem(array('orders_id' => $itm['id']), array('task' => 'type-id'));
                $data_debt = array(
                    'id' => $debt_item_old->id,
                    'state' => PROCESSING_STATUS,
                );
                $this->getServiceLocator()->get('Admin\Model\CustomerDebtTable')->saveItem(array('data' => $data_debt, 'item' => $debt_item_old), array('task' => 'edit-item'));
            }
        }
        $contact = $this->getServiceLocator()->get('Admin\Model\ContactTable')->getItem(array('id' => $items['contact_id']), null);

        if (empty($items)) {
            return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'not-found', 'type' => 'modal'));
        }

        $this->_viewModel['ctl'] = $this;
        $this->_viewModel['kovToken'] = $this->kiotviet_token;
        $this->_viewModel['items'] = $items;
        $this->_viewModel['contact'] = $contact;
        $this->_viewModel['user'] = $this->getServiceLocator()->get('Admin\Model\UserTable')->listItem(null, array('task' => 'cache'));
        $this->_viewModel['bill'] = $this->getServiceLocator()->get('Admin\Model\BillTable')->listItem(null, array('task' => 'by-contract'));
        $this->_viewModel['bill_type'] = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sale-bill-type')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
        $this->_viewModel['transport'] = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'transport')), array('task' => 'cache'));
        $this->_viewModel['type_of_carpet'] = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'type-of-carpet')), array('task' => 'cache'));
        $this->_viewModel['carpet_color'] = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'carpet-color')), array('task' => 'cache'));
        $this->_viewModel['tangled_color'] = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'tangled-color')), array('task' => 'cache'));
        $this->_viewModel['row_seats'] = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'row-seats')), array('task' => 'cache'));
        $this->_viewModel['flooring'] = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'flooring')), array('task' => 'cache'));
        $this->_viewModel['production_department'] = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'production-department')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
        $this->_viewModel['product_type'] = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'product-type')), array('task' => 'cache'));
        $this->_viewModel['status'] = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'status')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));

        $viewModel = new ViewModel($this->_viewModel);
        $viewModel->setTerminal(true);

        return $viewModel;
    }

    public function printAction()
    {

        $ids = !empty($this->_params['data']['cid']) ? $this->_params['data']['cid'] : [$this->params('id')];
        $items = $this->getServiceLocator()->get('Admin\Model\ContractTable')->listItem(array('ids' => $ids), array('task' => 'list-print-multi'));
        $items = $items->toArray();

        if (empty($items)) {
            return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'not-found', 'type' => 'modal'));
        }

        $this->_viewModel['items'] = $items;
        $this->_viewModel['units'] = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'unit')), array('task' => 'cache')), array('key' => 'id', 'value' => 'object'));
        $this->_viewModel['products'] = $this->getServiceLocator()->get('Admin\Model\ProductsTable')->listItem(null, array('task' => 'cache'));
        $this->_viewModel['user'] = $this->getServiceLocator()->get('Admin\Model\UserTable')->listItem(null, array('task' => 'cache'));
        $this->_viewModel['product_type'] = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'product-type')), array('task' => 'cache'));
        $this->_viewModel['branch'] = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sale-branch')), array('task' => 'cache'));
        $this->_viewModel['location_city'] = $this->getServiceLocator()->get('Admin\Model\LocationsTable')->listItem(array('level' => 1), array('task' => 'cache'));
        $this->_viewModel['location_district'] = $this->getServiceLocator()->get('Admin\Model\LocationsTable')->listItem(array('level' => 2), array('task' => 'cache'));
        $this->_viewModel['warehouse'] = $this->getServiceLocator()->get('Admin\Model\WarehouseTable')->listItem(null, array('task' => 'cache'));

        $viewModel = new ViewModel($this->_viewModel);
        $viewModel->setTerminal(true);

        return $viewModel;
    }

    // Xuất mẫu hóa đơn VAT
    public function exportVatAction()
    {
        $dateFormat = new \ZendX\Functions\Date();
        $items = $this->getServiceLocator()->get('Admin\Model\ContractDetailTable')->listItem(array('ssFilter' => $this->_params['data']), array('task' => 'list-item', 'paginator' => false))->toArray();

        $units = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'unit')), array('task' => 'cache'));

        require_once PATH_VENDOR . '/Excel/PHPExcel.php';

        $config = array('sheetData' => 0, 'headRow' => 1, 'startRow' => 2, 'startColumn' => 0);
        $arrColumn = array('A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z', 'AA', 'AB', 'AC', 'AD', 'AE', 'AF', 'AG', 'AH', 'AI', 'AJ', 'AK', 'AL', 'AM', 'AN', 'AO', 'AP', 'AQ', 'AR', 'AS', 'AT', 'AU', 'AV', 'AW', 'AX', 'AY', 'AZ', 'BA', 'BB', 'BC', 'BD', 'BE', 'BF', 'BG', 'BH', 'BI', 'BJ', 'BK', 'BL', 'BM', 'BN', 'BO', 'BP', 'BQ', 'BR', 'BS', 'BT', 'BU', 'BV', 'BW', 'BX', 'BY', 'BZ');

        // Cấu hình mảng dữ liệu: Đã đổi Ngày hóa đơn sang format_code => '@' (Text)
        $arrData = array(
            array('field' => 'stt', 'title' => 'Số thứ tự hóa đơn (*)', 'align' => 'center', 'format_code' => 'General'),
            array('field' => 'contract_date', 'title' => 'Ngày hóa đơn', 'type' => 'date', 'align' => 'center', 'format_code' => '@'), // Để dạng Text cứng
            array('field' => 'company_name', 'title' => 'Tên khách hàng', 'format_code' => '@'),
            array('field' => 'company_address', 'title' => 'Địa chỉ', 'format_code' => '@'),
            array('field' => 'company_mst', 'title' => 'Mã số thuế', 'align' => 'center', 'format_code' => '@'), // Để dạng Text cứng giữ số 0
            array('field' => 'customer_name', 'title' => 'Người mua hàng', 'format_code' => '@'),
            array('field' => 'company_email', 'title' => 'Email', 'format_code' => '@'),
            array('field' => 'pay_type', 'title' => 'Hình thức thanh toán', 'align' => 'center', 'format_code' => '@'),
            array('field' => 'percent_vat', 'title' => 'Thuế suất GTGT (%)', 'align' => 'center', 'format_code' => '#,##0'),
            array('field' => 'contract_vat', 'title' => 'Tiền thuế GTGT', 'align' => 'right', 'format_code' => '#,##0'),
            array('field' => 'products_name_vat', 'title' => 'Tên hàng hóa/dịch vụ (*)'),
            array('field' => 'products_unit_id', 'title' => 'Đơn vị', 'type' => 'data_source', 'data_source' => $units, 'align' => 'center'),
            array('field' => 'numbers', 'title' => 'Số lượng', 'align' => 'right', 'format_code' => '#,##0'),
            array('field' => 'price', 'title' => 'Đơn giá', 'align' => 'right', 'format_code' => '#,##0'),
            array('field' => 'total', 'title' => 'Thành tiền', 'align' => 'right', 'format_code' => '#,##0'),
        );

        // Create new PHPExcel object
        $objPHPExcel = new \PHPExcel();
        $sheet = $objPHPExcel->setActiveSheetIndex($config['sheetData']);

        // Dữ liệu tiêu đề cột
        $startColumn = $config['startColumn'];
        foreach ($arrData as $key => $data) {
            $sheet->setCellValue($arrColumn[$startColumn] . $config['headRow'], $data['title']);
            $sheet->getStyle($arrColumn[$startColumn] . $config['headRow'])->getFont()->setBold(true);
            $sheet->getStyle($arrColumn[$startColumn] . $config['headRow'])->getAlignment()->setHorizontal(\PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
            $startColumn++;
        }

        // Dữ liệu data
        $startRow = $config['startRow'];
        $i = 1;
        $contract_id = '';
        $tm = array();

        foreach ($items as $item) {
            $net_numbers = $item['numbers'] - $item['numbers_return'];
            $item['percent_vat'] = $this->_params['settings']['General.System.Vat']['value'];
            $item['numbers'] = $net_numbers;
            $item['price'] = round($item['price'] / (1 + $item['percent_vat'] / 100));
            $item['total'] = round($net_numbers * $item['price']);
            $item['pay_type'] = 'TM/CK';
            if (array_key_exists($item['contract_id'], $tm)) {
                $tm[$item['contract_id']] += $item['total'];
            } else {
                $tm[$item['contract_id']] = $item['total'];
            }
            if ($item['contract_price_total'] - ($tm[$item['contract_id']] + $item['contract_vat']) == 1) {
                $item['total'] += 1;
            }
            if ($item['contract_price_total'] - ($tm[$item['contract_id']] + $item['contract_vat']) == 2) {
                $item['total'] += 2;
            }
            if ($item['contract_price_total'] - ($tm[$item['contract_id']] + $item['contract_vat']) == 3) {
                $item['total'] += 3;
            }
            if ($item['contract_price_total'] - ($tm[$item['contract_id']] + $item['contract_vat']) == -1) {
                $item['total'] -= 1;
            }
            if ($item['contract_price_total'] - ($tm[$item['contract_id']] + $item['contract_vat']) == -2) {
                $item['total'] -= 2;
            }
            if ($item['contract_price_total'] - ($tm[$item['contract_id']] + $item['contract_vat']) == -3) {
                $item['total'] -= 3;
            }

            if ($item['contract_id'] != $contract_id) {
                $contract_id = $item['contract_id'];
                $item['stt'] = $i;
                $i++;
            } else {
                $item['stt'] = $i - 1;
                $item['contract_date'] =
                $item['company_name'] =
                $item['company_address'] =
                $item['company_mst'] =
                $item['customer_name'] =
                $item['company_email'] =
                $item['pay_type'] =
                $item['percent_vat'] =
                $item['contract_vat'] = '';
            }

            $startColumn = $config['startColumn'];
            foreach ($arrData as $key => $data) {
                $colLetter = $arrColumn[$startColumn];
                $cellCoordinate = $colLetter . $startRow;
                $value = $item[$data['field']];

                switch ($data['type']) {
                    case 'date':
                        $formatDate = $data['format'] ? $data['format'] : 'd/m/Y';
                        // Định dạng chuỗi ngày d/m/Y sạch sẽ, nếu dòng trống do gộp thì giữ rỗng ''
                        $value = (!empty($value)) ? $dateFormat->formatToView($value, $formatDate) : '';
                        break;
                    case 'data_source':
                        $field = $data['data_source_field'] ? $data['data_source_field'] : 'name';
                        $value = $data['data_source'][$value][$field];
                        break;
                }

                // Ép kiểu số float đối với các trường số (loại trừ các trường có format_code là Text @ hoặc General)
                if (isset($data['format_code']) && $data['format_code'] !== '@' && $data['format_code'] !== 'General' && $value !== '') {
                    $value = (float)$value;
                }

                // Ghi dữ liệu vào ô (Nếu cấu hình format_code là '@' thì ép kiểu Text chuỗi Explicit để bảo toàn dữ liệu gốc)
                if (isset($data['format_code']) && $data['format_code'] === '@') {
                    $sheet->setCellValueExplicit($cellCoordinate, $value, \PHPExcel_Cell_DataType::TYPE_STRING);
                } else {
                    $sheet->setCellValue($cellCoordinate, $value);
                }

                $cellStyle = $sheet->getStyle($cellCoordinate);

                // Xử lý Căn lề (Align)
                if (isset($data['align'])) {
                    switch ($data['align']) {
                        case 'center':
                            $cellStyle->getAlignment()->setHorizontal(\PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                            break;
                        case 'right':
                            $cellStyle->getAlignment()->setHorizontal(\PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                            break;
                        case 'left':
                            $cellStyle->getAlignment()->setHorizontal(\PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                            break;
                    }
                }

                // Áp dụng mã định dạng format_code vào ô Excel
                if (isset($data['format_code']) && $value !== '') {
                    $cellStyle->getNumberFormat()->setFormatCode($data['format_code']);
                }

                $startColumn++;
            }

            $startRow++;
        }

        // Tự động giãn chiều rộng cột (Auto Fit)
        $maxColumnIndex = $config['startColumn'] + count($arrData);
        for ($col = $config['startColumn']; $col < $maxColumnIndex; $col++) {
            $sheet->getColumnDimension($arrColumn[$col])->setAutoSize(true);
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . 'Don_xuat_vat_' . date('d-m-Y') . '.xlsx"');
        header('Cache-Control: max-age=0');
        header('Cache-Control: max-age=1');
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
        header('Cache-Control: cache, must-revalidate');
        header('Pragma: public');

        $objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        $objWriter->save('php://output');
        exit;
    }

    // Xuất mẫu hóa đơn máy tính tiền
    public function exportPosAction()
    {
        $dateFormat = new \ZendX\Functions\Date();
        $items = $this->getServiceLocator()->get('Admin\Model\ContractDetailTable')->listItem(array('ssFilter' => $this->_params['data']), array('task' => 'list-item', 'paginator' => false))->toArray();

        $units = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'unit')), array('task' => 'cache'));
        $location_city = $this->getServiceLocator()->get('Admin\Model\LocationsTable')->listItem(array('level' => 1), array('task' => 'cache'));
        $location_district = $this->getServiceLocator()->get('Admin\Model\LocationsTable')->listItem(array('level' => 2), array('task' => 'cache'));


        require_once PATH_VENDOR . '/Excel/PHPExcel.php';

        $config = array('sheetData' => 0, 'headRow' => 1, 'startRow' => 2, 'startColumn' => 0);
        $arrColumn = array('A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z', 'AA', 'AB', 'AC', 'AD', 'AE', 'AF', 'AG', 'AH', 'AI', 'AJ', 'AK', 'AL', 'AM', 'AN', 'AO', 'AP', 'AQ', 'AR', 'AS', 'AT', 'AU', 'AV', 'AW', 'AX', 'AY', 'AZ', 'BA', 'BB', 'BC', 'BD', 'BE', 'BF', 'BG', 'BH', 'BI', 'BJ', 'BK', 'BL', 'BM', 'BN', 'BO', 'BP', 'BQ', 'BR', 'BS', 'BT', 'BU', 'BV', 'BW', 'BX', 'BY', 'BZ');

        // Cấu hình định dạng qua format_code trực tiếp tại mảng cấu hình dữ liệu này
        $arrData = array(
            array('field' => 'stt', 'title' => 'Số thứ tự hóa đơn (*)', 'align' => 'center', 'format_code' => 'General'),
            array('field' => 'contract_date', 'title' => 'Ngày hóa đơn', 'type' => 'date', 'align' => 'center', 'format_code' => '@'),
            array('field' => 'company_name', 'title' => 'Tên đơn vị mua hàng', 'format_code' => '@'),
            array('field' => 'company_mst', 'title' => 'Mã số thuế', 'align' => 'center', 'format_code' => '@'), // Định dạng văn bản để giữ số 0
            array('field' => 'company_address', 'title' => 'Địa chỉ', 'format_code' => '@'),
            array('field' => 'customer_name', 'title' => 'Người mua hàng', 'format_code' => '@'),
            array('field' => 'company_email', 'title' => 'Email', 'format_code' => '@'),
            array('field' => 'customer_phone', 'title' => 'Số điện thoại', 'format_code' => '@', 'align' => 'center'), // Định dạng văn bản để giữ số 0
            array('field' => 'customer_cccd', 'title' => 'Căn cước công dân', 'format_code' => '@', 'align' => 'center'), // Định dạng văn bản để giữ số 0
            array('field' => 'pay_type', 'title' => 'Hình thức thanh toán (*)', 'align' => 'center', 'format_code' => '@'),
            array('field' => 'percent_vat', 'title' => 'Thuế suất GTGT (%)', 'align' => 'center', 'format_code' => '#,##0'),
            array('field' => 'contract_vat', 'title' => 'Tiền thuế GTGT', 'align' => 'right', 'format_code' => '#,##0'),
            array('field' => 'products_name_vat', 'title' => 'Tên hàng hóa/dịch vụ (*)'),
            array('field' => 'products_unit_id', 'title' => 'Đơn vị', 'type' => 'data_source', 'data_source' => $units, 'align' => 'center'),
            array('field' => 'numbers', 'title' => 'Số lượng', 'align' => 'center', 'format_code' => '#,##0'),
            array('field' => 'price', 'title' => 'Đơn giá', 'align' => 'right', 'format_code' => '#,##0'),
            array('field' => 'total', 'title' => 'Thành tiền', 'align' => 'right', 'format_code' => '#,##0'),
        );

        // Create new PHPExcel object
        $objPHPExcel = new \PHPExcel();
        $sheet = $objPHPExcel->setActiveSheetIndex($config['sheetData']);

        // Dữ liệu tiêu đề cột
        $startColumn = $config['startColumn'];
        foreach ($arrData as $key => $data) {
            $sheet->setCellValue($arrColumn[$startColumn] . $config['headRow'], $data['title']);
            $sheet->getStyle($arrColumn[$startColumn] . $config['headRow'])->getFont()->setBold(true);
            $sheet->getStyle($arrColumn[$startColumn] . $config['headRow'])->getAlignment()->setHorizontal(\PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
            $startColumn++;
        }

        // Dữ liệu data
        $startRow = $config['startRow'];
        $i = 1;
        $contract_id = '';
        $tm = array();
        foreach ($items as $item) {
            $net_numbers = $item['numbers'] - $item['numbers_return'];
            $item['percent_vat'] = $this->_params['settings']['General.System.Vat']['value'];
            $item['numbers'] = $net_numbers;
            $item['price'] = round($item['price'] / (1 + $item['percent_vat'] / 100));
            $item['total'] = round($net_numbers * $item['price']);
            $item['pay_type'] = 'TM/CK';
            $item['customer_name'] = $item['option_mtt'] == 'cn' ? $item['customer_name'] : 'Bán cho người tiêu dùng';
            $item['customer_phone'] = $item['option_mtt'] == 'cn' ? $item['customer_phone'] : '';
            $item['company_address'] = $item['option_mtt'] == 'cn' ? $location_district[$item['location_district_id']]['name'] . ' - ' . $location_city[$item['location_city_id']]['name'] : '';

            if (array_key_exists($item['contract_id'], $tm)) {
                $tm[$item['contract_id']] += $item['total'];
            } else {
                $tm[$item['contract_id']] = $item['total'];
            }
            if ($item['contract_price_total'] - ($tm[$item['contract_id']] + $item['contract_vat']) == 1) {
                $item['total'] += 1;
            }
            if ($item['contract_price_total'] - ($tm[$item['contract_id']] + $item['contract_vat']) == 2) {
                $item['total'] += 2;
            }
            if ($item['contract_price_total'] - ($tm[$item['contract_id']] + $item['contract_vat']) == 3) {
                $item['total'] += 3;
            }
            if ($item['contract_price_total'] - ($tm[$item['contract_id']] + $item['contract_vat']) == -1) {
                $item['total'] -= 1;
            }
            if ($item['contract_price_total'] - ($tm[$item['contract_id']] + $item['contract_vat']) == -2) {
                $item['total'] -= 2;
            }
            if ($item['contract_price_total'] - ($tm[$item['contract_id']] + $item['contract_vat']) == -3) {
                $item['total'] -= 3;
            }

            if ($item['contract_id'] != $contract_id) {
                $contract_id = $item['contract_id'];
                $item['stt'] = $i;
                $i++;
            } else {
                $item['stt'] = $i - 1;
                $item['contract_date'] =
                $item['company_name'] =
                $item['company_address'] =
                $item['company_mst'] =
                $item['customer_name'] =
                $item['company_email'] =
                $item['customer_phone'] =
                $item['customer_cccd'] =
                $item['pay_type'] =
                $item['percent_vat'] =
                $item['contract_vat'] = '';
            }

            $startColumn = $config['startColumn'];
            foreach ($arrData as $key => $data) {
                $colLetter = $arrColumn[$startColumn];
                $cellCoordinate = $colLetter . $startRow;
                $value = $item[$data['field']];

                switch ($data['type']) {
                    case 'date':
                        $formatDate = $data['format'] ? $data['format'] : 'd/m/Y';
                        // Sửa lỗi: Nếu ngày rỗng (do gộp dòng ở trên) thì gán rỗng '', ngược lại mới format d/m/Y
                        $value = (!empty($value)) ? $dateFormat->formatToView($value, $formatDate) : '';
                        break;
                    case 'data_source':
                        $field = $data['data_source_field'] ? $data['data_source_field'] : 'name';
                        $value = $data['data_source'][$value][$field];
                        break;
                }

                // Nếu cấu hình định dạng là Số (Number) thì ép kiểu PHP về float để Excel nhận diện tính toán được
                if (isset($data['format_code']) && $data['format_code'] !== '@' && $data['format_code'] !== 'General' && $value !== '') {
                    $value = (float)$value;
                }

                // Ghi dữ liệu vào ô dựa trên định dạng
                if (isset($data['format_code']) && $data['format_code'] === '@') {
                    // Ép kiểu TYPE_STRING để không bao giờ bị Excel cắt mất số 0 ở đầu chuỗi dữ liệu
                    $sheet->setCellValueExplicit($cellCoordinate, $value, \PHPExcel_Cell_DataType::TYPE_STRING);
                } else {
                    $sheet->setCellValue($cellCoordinate, $value);
                }

                $cellStyle = $sheet->getStyle($cellCoordinate);

                // Xử lý Căn lề (Align)
                if (isset($data['align'])) {
                    switch ($data['align']) {
                        case 'center':
                            $cellStyle->getAlignment()->setHorizontal(\PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                            break;
                        case 'right':
                            $cellStyle->getAlignment()->setHorizontal(\PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                            break;
                        case 'left':
                            $cellStyle->getAlignment()->setHorizontal(\PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                            break;
                    }
                }

                // Áp dụng mã định dạng format_code vào ô Excel (General, @, #,##0, v.v...)
                if (isset($data['format_code']) && $value !== '') {
                    $cellStyle->getNumberFormat()->setFormatCode($data['format_code']);
                }

                $startColumn++;
            }

            $startRow++;
        }

        // Tự động giãn chiều rộng cột (Auto Fit) dựa trên toàn bộ dữ liệu thực tế sau khi lặp xong
        $maxColumnIndex = $config['startColumn'] + count($arrData);
        for ($col = $config['startColumn']; $col < $maxColumnIndex; $col++) {
            $sheet->getColumnDimension($arrColumn[$col])->setAutoSize(true);
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . 'Don_xuat_may_tinh_tien_' . date('d-m-Y') . '.xlsx"');
        header('Cache-Control: max-age=0');
        header('Cache-Control: max-age=1');
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
        header('Cache-Control: cache, must-revalidate');
        header('Pragma: public');

        $objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        $objWriter->save('php://output');
        exit;
    }

    # xuất file excel import vtp
    public function exportToVtpAction()
    {
        $dateFormat = new \ZendX\Functions\Date();
        $items = $this->getServiceLocator()->get('Admin\Model\ContractTable')->listItem(array('ids' => $this->_params['data']['cid']), array('task' => 'list-print-multi'))->toArray();

        $location_city = $this->getServiceLocator()->get('Admin\Model\LocationsTable')->listItem(array('level' => 1), array('task' => 'cache'));
        $location_district = $this->getServiceLocator()->get('Admin\Model\LocationsTable')->listItem(array('level' => 2), array('task' => 'cache'));
        $location_town = $this->getServiceLocator()->get('Admin\Model\LocationsTable')->listItem(array('level' => 3), array('task' => 'cache'));
        $fee_type = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'fee-type')), array('task' => 'cache-alias'));
        //Include PHPExcel
        require_once PATH_VENDOR . '/Excel/PHPExcel.php';

        // Config
        $config = array(
            'sheetData' => 0,
            'headRow' => 1,
            'startRow' => 2,
            'startColumn' => 0,
        );

        // Column
        $arrColumn = array('A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z', 'AA', 'AB', 'AC', 'AD', 'AE', 'AF', 'AG', 'AH', 'AI', 'AJ', 'AK', 'AL', 'AM', 'AN', 'AO', 'AP', 'AQ', 'AR', 'AS', 'AT', 'AU', 'AV', 'AW', 'AX', 'AY', 'AZ', 'BA', 'BB', 'BC', 'BD', 'BE', 'BF', 'BG', 'BH', 'BI', 'BJ', 'BK', 'BL', 'BM', 'BN', 'BO', 'BP', 'BQ', 'BR', 'BS', 'BT', 'BU', 'BV', 'BW', 'BX', 'BY', 'BZ');

        // Data Export
        $arrData = array(
            array('field' => 'stt', 'title' => 'STT'),
            array('field' => 'shipped_date', 'type' => 'date', 'title' => 'NGÀY', 'format' => 'd/m/Y'),
            array('field' => 'code', 'title' => 'Mã đơn hàng'),
            array('field' => 'name', 'title' => 'Tên người nhận(*)'),
            array('field' => 'phone', 'title' => 'Số ĐT ngươi nhận(*)'),
            array('field' => 'address', 'title' => 'Địa chỉ(*)'),
            array('field' => 'product_name', 'title' => 'Tên hàng hóa(*)'),
            array('field' => 'product_numbers', 'title' => 'Số lượng'),
            array('field' => 'product_weight', 'title' => 'Trọng lượng(gam)'),
            array('field' => 'product_price', 'title' => 'Giá trị hàng(VND)(*)'),
            array('field' => 'product_total', 'title' => 'Tiền thu hộ COD(VND)'),
//            array('field' => 'price_owed', 'title' => 'Tiền thu hộ COD(VND)'),
            array('field' => 'product_type', 'title' => 'Loại hàng hóa)(*)'),
            array('field' => 'special', 'title' => 'Tính chất đặc biệt'),
            array('field' => 'service', 'title' => 'Dịch vụ(*)'),
            array('field' => 'service_other', 'title' => 'Dịch vụ cộng thêm'),
            array('field' => 'money', 'title' => 'Thu tiền xem hàng'),
            array('field' => 'product_length', 'title' => 'Dài(cm)'),
            array('field' => 'product_width', 'title' => 'Rộng(cm)'),
            array('field' => 'product_height', 'title' => 'Cao(cm)'),
            array('field' => 'fee_type', 'title' => 'Người trả cước', 'type' => 'data_source', 'data_source' => $fee_type),
            array('field' => 'require_other', 'title' => 'Yêu cầu khác'),
            array('field' => 'delivery_time_note', 'title' => 'Thời gian hẹn lấy'),
            array('field' => 'delivery_time', 'title' => 'Thời gian giao')
        );

        // Create new PHPExcel object
        $objPHPExcel = new \PHPExcel();

        // Set document properties
        $objPHPExcel->getProperties()->setCreator($this->_userInfo->getUserInfo('name'))
            ->setLastModifiedBy($this->_userInfo->getUserInfo('username'))
            ->setTitle("Don_kinh_doanh_" . date('d-m-Y'));

        // Dữ liệu tiêu đề cột
        $startColumn = $config['startColumn'];
        foreach ($arrData as $key => $data) {
            $objPHPExcel->setActiveSheetIndex($config['sheetData'])->setCellValue($arrColumn[$startColumn] . $config['headRow'], $data['title']);
            $objPHPExcel->getActiveSheet()->getStyle($arrColumn[$startColumn] . $config['headRow'])->getFont()->setBold(true);
            $objPHPExcel->getActiveSheet()->getColumnDimension($arrColumn[$startColumn])->setAutoSize(true);
            $startColumn++;
        }

        // Dữ liệu data
        $startRow = $config['startRow'];
        $i = 1;

        foreach ($items as $item) {
            $item['stt'] = $i;
            $options = unserialize($item['options']);
            $item['address'] = $item['address'] . ', ' . $location_district[$item['location_district_id']]['name'] . ', ' . $location_city[$item['location_city_id']]['name'];

//            $item['fee_type'] = 'Người gửi trả';
            if ($item['deliver_work_shift'] == 1)
                $item['delivery_time'] = 'Buổi sáng';
            elseif ($item['deliver_work_shift'] == 2)
                $item['delivery_time'] = 'Buổi chiều';
            elseif ($item['deliver_work_shift'] == 3)
                $item['delivery_time'] = 'Buổi tối';
            else
                $item['delivery_time'] = 'Cả ngày';
            $item['product_name'] = '';
            $item['product_numbers'] = $item['product_numbers'] = $item['product_weight'] = $item['product_price'] = $item['product_total'] = $item['product_length'] = $item['product_width'] = $item['product_height'] = 0;

            foreach ($options['product'] as $product) {
                $item['product_name'] .= $product['full_name'] . ' + ';
                $item['product_numbers'] += $product['numbers'];
                $item['product_weight'] += $product['weight'];
                $item['product_price'] += $product['total'];
                $item['product_total'] += $product['total'];
                $item['product_length'] += $product['weight'] > 1 ? $product['length'] : 0;
                $item['product_width'] += $product['weight'] > 1 ? $product['width'] : 0;
                $item['product_height'] += $product['weight'] > 1 ? $product['height'] : 0;
            }
            $item['product_weight'] = $item['product_weight'] * 1000;

            $item['product_total'] = $item['product_total'] - $item['paid_cash'] - $item['paid_transfer'] - $item['discount'] + $item['fee_other'];

            $startColumn = $config['startColumn'];
            foreach ($arrData as $key => $data) {
                switch ($data['type']) {
                    case 'date':
//                        $formatDate = $data['format'] ? $data['format'] : 'd/m/Y';
//                        $value = '\''.date($formatDate,strtotime($item[$data['field']]));// $dateFormat->formatToView($item[$data['field']], $formatDate);
                        $value = $dateFormat->formatToView($item[$data['field']], 'd/m/Y');
                        break;
                    case 'data_source':
                        $field = $data['data_source_field'] ? $data['data_source_field'] : 'name';
                        $value = $data['data_source'][$item[$data['field']]][$field];
                        break;
                    default:
                        $value = $item[$data['field']];
                }
                $objPHPExcel->setActiveSheetIndex($config['sheetData'])->setCellValue($arrColumn[$startColumn] . $startRow, $value);
                $objPHPExcel->setActiveSheetIndex($config['sheetData'])->getStyle($arrColumn[$startColumn] . $startRow)->getAlignment()->setWrapText(true);
                $startColumn++;
            }

            $startRow++;
            $i++;
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . 'Don_xuat_viettel_post_' . date('d-m-Y') . '.xlsx"');
        header('Cache-Control: max-age=0');
        header('Cache-Control: max-age=1');
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
        header('Cache-Control: cache, must-revalidate');
        header('Pragma: public');

        $objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        $objWriter->save('php://output');
        exit;

        return $this->response;
    }

    // Xác nhận đã xuất kho
    public function shippedAction()
    {
        if ($this->getRequest()->isPost()) {
            if (!empty($this->_params['data']['cid'])) {
                $cid = $this->_params['data']['cid'];
                $count_update = 0;
                foreach ($cid as $id) {
                    $contract = $this->getTable()->getItem(array('id' => $id));
                    // Chỉ lấy ra những đơn hàng đang xử lý
                    if ($contract['shipped'] == 0) {
                        $params['data']['id'] = $id;
                        $params['data']['shipped'] = 1;
                        $count_update += 1;
                        $this->getTable()->saveItem($params, array('task' => 'update-shipped'));
                    }
                }
                $message = ' Đã xác nhận ' . $count_update . ' đơn hàng được xuất kho';
                $this->flashMessenger()->addSuccessMessage($message);
            }
        }
        $this->goRoute(array('action' => 'index'));
    }

    // Xác nhận đã xuất hóa đơn
    public function invoicedAction()
    {
        if ($this->getRequest()->isPost()) {
            if (!empty($this->_params['data']['cid'])) {
                $cid = $this->_params['data']['cid'];
                $count_update = 0;
                $connection = $this->getConnection();
                foreach ($cid as $id) {
                    $contract = $this->getTable()->getItem(array('id' => $id));
                    // Chỉ lấy ra những đơn hàng hoàn thành
                    if ($contract['state'] == COMPLETE_STATUS && $contract['invoiced'] == 0) {
                        $params['data']['id'] = $id;
                        $params['data']['invoiced'] = 1;
                        $count_update += 1;

                        ##### begin #####
                        $connection->beginTransaction();
                        # cập nhật trạng thái xuất hóa đơn cho đơn hàng
                        $this->getTable()->saveItem($params, array('task' => 'update-invoiced'));
                        $contract = $this->getTable()->getItem(array('id' => $id));
                        # thêm phiếu xuất vat cho xuất nhập vat
                        $contract_detail = $this->getServiceLocator()->get('Admin\Model\ContractDetailTable')->listItem(array('contract_id' => $id), array('task' => 'list-ajax'));

                        $_SAN5CHO = $_SAN7CHO = 0;

                        foreach ($contract_detail as $key => $item) {
                            $number = $item['numbers'] - $item['numbers_return'];

                            # tính tổng số lượng xe 5 cho xe 7 chỗ.
                            $first_code = explode("-", $item['products_code'])[0];
                            if ($first_code == 'SAN5CHO') {
                                $_SAN5CHO += $number;
                            }
                            if ($first_code == 'SAN7CHO') {
                                $_SAN7CHO += $number;
                            }

                            if ($number > 0) {
                                # Tạo phiếu xuất theo id sản phẩm
                                $ssFilter = array(
                                    'filter_sale_branch_id' => $item['sale_branch_id'],
                                    'filter_products_id' => $item['product_id']
                                );
                                $count_products_vat = $this->getServiceLocator()->get('Admin\Model\WarehouseVatDetailTable')->countItem(array('ssFilter' => $ssFilter), array('task' => 'list-item'));
                                $quantity_begin = 0;
                                if ($count_products_vat > 0) {
                                    $products_vat = $this->getServiceLocator()->get('Admin\Model\WarehouseVatDetailTable')->listItem(array('ssFilter' => $ssFilter), array('task' => 'list-item', 'paginator' => false))->toArray();
                                    $pr_item = $products_vat[0];
                                    $quantity_begin = $pr_item['quantity_end'];
                                }

                                $data_vat = array(
                                    'quantity' => $number,
                                    'quantity_begin' => $quantity_begin,
                                    'quantity_end' => $quantity_begin - $number,
                                    'products_id' => $item['product_id'],
                                    'contract_detail_id' => $item['id'],
                                    'type' => 'out',
                                    'note' => '',

                                    'contract_code' => $contract['code'],
                                    'contract_id' => $contract['id'],
                                    'sale_branch_id' => $contract['sale_branch_id'],
                                    'user_id' => $contract['created_by'],
                                    'created' => $contract['date_invoice'],
                                    'created_by' => $contract['created_by'],
                                );
                                $this->getServiceLocator()->get('Admin\Model\WarehouseVatDetailTable')->saveItem(array('data' => $data_vat), array('task' => 'add-item'));
                            }
                        }

                        # thêm bản ghi vat tổng hợp cho xe 5 chỗ
                        if ($_SAN5CHO > 0) {
                            $pro5 = $this->getServiceLocator()->get('Admin\Model\ProductsTable')->getItem(array('code' => 'SAN5CHO'), array('task' => 'code'));
                            $ssFilter = array(
                                'filter_sale_branch_id' => $contract['sale_branch_id'],
                                'filter_products_code' => 'SAN5CHO'
                            );
                            $paginator = array(
                                'currentPageNumber' => 1,
                                'itemCountPerPage' => 1
                            );
                            $quantity_begin = 0;
                            $count_products_vat = $this->getServiceLocator()->get('Admin\Model\WarehouseVatDetailTable')->countItem(array('ssFilter' => $ssFilter), array('task' => 'list-item'));
                            if ($count_products_vat > 0) {
                                $products_vat = $this->getServiceLocator()->get('Admin\Model\WarehouseVatDetailTable')->listItem(array('ssFilter' => $ssFilter, 'paginator' => $paginator), array('task' => 'list-item'))->toArray();
                                $pr_item = $products_vat[0];
                                $quantity_begin = $pr_item['quantity_end'];
                            }

                            $data_vat_5 = array(
                                'quantity' => $_SAN5CHO,
                                'quantity_begin' => $quantity_begin,
                                'quantity_end' => $quantity_begin - $_SAN5CHO,
                                'products_id' => $pro5['id'],
                                'type' => 'out',
                                'note' => '',

                                'contract_code' => $contract['code'],
                                'contract_id' => $contract['id'],
                                'sale_branch_id' => $contract['sale_branch_id'],
                                'user_id' => $contract['created_by'],
                                'created' => $contract['date_invoice'],
                                'created_by' => $contract['created_by'],
                            );
                            $this->getServiceLocator()->get('Admin\Model\WarehouseVatDetailTable')->saveItem(array('data' => $data_vat_5), array('task' => 'add-item'));
                        }

                        # thêm bản ghi vat tổng hợp cho xe 7 chỗ
                        if ($_SAN7CHO > 0) {
                            $pro5 = $this->getServiceLocator()->get('Admin\Model\ProductsTable')->getItem(array('code' => 'SAN7CHO'), array('task' => 'code'));
                            $ssFilter = array(
                                'filter_sale_branch_id' => $contract['sale_branch_id'],
                                'filter_products_code' => 'SAN7CHO'
                            );
                            $paginator = array(
                                'currentPageNumber' => 1,
                                'itemCountPerPage' => 1
                            );
                            $quantity_begin = 0;
                            $count_products_vat = $this->getServiceLocator()->get('Admin\Model\WarehouseVatDetailTable')->countItem(array('ssFilter' => $ssFilter), array('task' => 'list-item'));
                            if ($count_products_vat > 0) {
                                $products_vat = $this->getServiceLocator()->get('Admin\Model\WarehouseVatDetailTable')->listItem(array('ssFilter' => $ssFilter, 'paginator' => $paginator), array('task' => 'list-item'))->toArray();
                                $pr_item = $products_vat[0];
                                $quantity_begin = $pr_item['quantity_end'];
                            }

                            $data_vat_7 = array(
                                'quantity' => $_SAN7CHO,
                                'quantity_begin' => $quantity_begin,
                                'quantity_end' => $quantity_begin - $_SAN7CHO,
                                'products_id' => $pro5['id'],
                                'type' => 'out',
                                'note' => '',

                                'contract_code' => $contract['code'],
                                'contract_id' => $contract['id'],
                                'sale_branch_id' => $contract['sale_branch_id'],
                                'user_id' => $contract['created_by'],
                                'created' => $contract['date_invoice'],
                                'created_by' => $contract['created_by'],
                            );
                            $this->getServiceLocator()->get('Admin\Model\WarehouseVatDetailTable')->saveItem(array('data' => $data_vat_7), array('task' => 'add-item'));
                        }
                        $connection->commit();
                        ##### end #####
                    }
                }
                $message = ' Đã xác nhận ' . $count_update . ' đơn hàng được xuất hóa đơn';
                $this->flashMessenger()->addSuccessMessage($message);
            }
        }
        $this->goRoute(array('action' => 'index'));
    }

    // Xác nhận đang giao hàng
    public function DeliveringAction()
    {
        if ($this->getRequest()->isPost()) {
            if (!empty($this->_params['data']['cid'])) {
                $cid = $this->_params['data']['cid'];
                $count_update = 0;
                $connection = $this->getConnection();
                $array_success = [];
                foreach ($cid as $id) {
                    $contract = $this->getTable()->getItem(array('id' => $id));
                    if (in_array($contract['state'], array(PROCESSING_STATUS, NEW_STATUS))) {
                        $connection->beginTransaction();
                        // thay đổi trạng thái
                        $this->getTable()->saveItem(array('data' => array('id' => $id, 'state' => DELIVERING_STATUS)), array('task' => 'update-state'));
                        // ghi nhận ngày giao hàng
                        if ($contract['shipped'] == 0) {
                            $params['data']['id'] = $id;
                            $params['data']['shipped'] = 1;
                            $this->getTable()->saveItem($params, array('task' => 'update-shipped'));
                        }

                        # cập nhật tồn kho cho sản phẩm.
                        $products_detail = $this->getServiceLocator()->get('Admin\Model\ContractDetailTable')->listItem(array('contract_id' => $id), array('task' => 'list-ajax'));
                        foreach ($products_detail as $detail_item) {
                            $inventory = $this->getServiceLocator()->get('Admin\Model\ProductsInventoryTable')->getItem(array('products_id' => $detail_item->product_id, 'warehouse_id' => $contract['inventory_id']), array('task' => 'filter'));
                            $quantity_new = $inventory->quantity - $detail_item->numbers;
                            if ($quantity_new < 0) {
                                $this->flashMessenger()->addErrorMessage('Đơn hàng: ' . $contract['code'] . ' Số lượng sản phẩm "' . $inventory->products_name . '" trong kho "' . $inventory->warehouse_name . '" không đủ!');
                                $connection->rollback();
                                continue 2;
                            } else {
                                $this->getServiceLocator()->get('Admin\Model\ProductsInventoryTable')->saveItem(array('data' => array('quantity' => $quantity_new, 'id' => $inventory->id)), array('task' => 'edit-item'));
                            }

                        }

                        // chuyển trạng thái cho thu chi khách hàng
                        $debt_item_old = $this->getServiceLocator()->get('Admin\Model\CustomerDebtTable')->getItem(array('orders_id' => $id), array('task' => 'type-id'));
                        $data_debt = array(
                            'id' => $debt_item_old->id,
                            'state' => DELIVERING_STATUS,
                        );
                        $this->getServiceLocator()->get('Admin\Model\CustomerDebtTable')->saveItem(array('data' => $data_debt, 'item' => $debt_item_old), array('task' => 'edit-item'));

                        $count_update += 1;
                        $array_success[] = $contract['code'];

                        $connection->commit();
                    }
                }
                $message = ' Đã xác nhận ' . $count_update . ' đơn hàng ĐANG GIAO HÀNG: ' . implode(',', $array_success);
                $this->flashMessenger()->addSuccessMessage($message);
            }
        }
        $this->goRoute(array('action' => 'index'));
    }

    // Xác nhận hoàn thành
    public function CompleteAction()
    {
        if ($this->getRequest()->isPost()) {
            if (!empty($this->_params['data']['cid'])) {
                $cid = $this->_params['data']['cid'];
                $count_update = 0;
                $connection = $this->getConnection();
                $array_success = [];
                $array_error = [];
                foreach ($cid as $id) {
                    $contract = $this->getTable()->getItem(array('id' => $id));
                    if (in_array($contract['state'], array(DELIVERING_STATUS))) {
                        $connection->beginTransaction();
                        // thay đổi trạng thái
                        $this->getTable()->saveItem(array('data' => array('id' => $id, 'state' => COMPLETE_STATUS)), array('task' => 'update-state'));
                        // ghi nhận ngày giao hàng
                        if ($contract['shipped'] == 0) {
                            $params['data']['id'] = $id;
                            $params['data']['shipped'] = 1;
                            $this->getTable()->saveItem($params, array('task' => 'update-shipped'));
                        }

                        // chuyển trạng thái cho thu chi khách hàng
                        $debt_item_old = $this->getServiceLocator()->get('Admin\Model\CustomerDebtTable')->getItem(array('orders_id' => $id), array('task' => 'type-id'));
                        $data_debt = array(
                            'id' => $debt_item_old->id,
                            'state' => COMPLETE_STATUS,
                        );
                        $this->getServiceLocator()->get('Admin\Model\CustomerDebtTable')->saveItem(array('data' => $data_debt, 'item' => $debt_item_old), array('task' => 'edit-item'));

                        $count_update += 1;
                        $array_success[] = $contract['code'];

                        $connection->commit();
                    } else {
                        $array_error[] = $contract['code'];
                    }
                }
                $message = ' Đã xác nhận ' . $count_update . ' đơn hàng HOÀN THÀNH: ' . implode(',', $array_success);
                $this->flashMessenger()->addSuccessMessage($message);
                if (!empty($array_error)) {
                    $message2 = ' Đơn hàng: ' . implode(',', $array_error) . ' chưa ở trạng thái đang giao hàng không thể HOÀN THÀNH';
                    $this->flashMessenger()->addErrorMessage($message2);
                }
            }
        }
        $this->goRoute(array('action' => 'index'));
    }

    // Xác nhận không phẩn bổ khi tạo phiếu thu
    public function noChargeAction()
    {
        if ($this->getRequest()->isPost()) {
            if (!empty($this->_params['data']['cid'])) {
                $cid = $this->_params['data']['cid'];
                $count_update = 0;
                foreach ($cid as $id) {
                    $contract = $this->getTable()->getItem(array('id' => $id));
                    if ($contract['no_charge'] == 0) {
                        $params['data']['id'] = $id;
                        $params['data']['no_charge'] = 1;
                        $count_update += 1;
                        $this->getTable()->saveItem($params, array('task' => 'update-no-charge'));
                    }
                }
                $message = ' Đã xác nhận ' . $count_update . ' đơn hàng được xuất kho';
                $this->flashMessenger()->addSuccessMessage($message);
            }
        }
        $this->goRoute(array('action' => 'index'));
    }

    // Nhập cước phí vận chuyển
    public function importFeeAction()
    {
        $myForm = new \Admin\Form\Contract\Import($this->getServiceLocator(), $this->_params);
        $myForm->setInputFilter(new \Admin\Filter\Contract\Import($this->_params));
//        $this->_viewModel['caption'] = 'Nhập phụ phí phát sinh';
        $this->_viewModel['caption'] = 'Đối soát cước phí Viettel Post';
        $this->_viewModel['myForm'] = $myForm;
        $viewModel = new ViewModel($this->_viewModel);
        $date = new \ZendX\Functions\Date();
        $number = new \ZendX\Functions\Number();

        if ($this->getRequest()->isXmlHttpRequest()) {
            if ($this->getRequest()->isPost()) {
                if (!empty($this->_params['data']['ghtk_code'])) {
                    $contract = $this->getServiceLocator()->get('Admin\Model\ContractTable')->getItem(array('ghtk_code' => $this->_params['data']['ghtk_code']), array('task' => 'ghtk-code'));
                    if (empty($contract)) {
                        $contract = $this->getServiceLocator()->get('Admin\Model\ContractTable')->getItem(array('code' => $this->_params['data']['code']), array('task' => 'by-code'));
                    }
                    if (empty($contract)) {
                        echo 'Đơn hàng không tồn tại';
                    } else {
//                        if ($contract['fee_shipp'] > 0) {
//                            echo 'Đơn đã được cập nhật tự động';
//                        }
//                        else{
                            $check_date = $date->check_date_format_to_data($this->_params['data']['date']);
                            if ($check_date == true) {
                                $date = $date->formatToData($this->_params['data']['date'], 'Y-m-d');
                                $fee = $number->formatToData($this->_params['data']['fee']);
                                $check_exist = $this->getServiceLocator()->get('Admin\Model\ContractFeeTable')->countItem(['ssFilter' => ['filter_date' => $date, 'filter_contract_id' => $contract['id']]], array('task' => 'list-item'));
                                if ($check_exist == 0) {
                                    $params_data = array(
                                        'contract_id' => $contract['id'],
                                        'date' => $date,
                                        'fee' => $fee,
                                    );
                                    $id = $this->getServiceLocator()->get('Admin\Model\ContractFeeTable')->saveItem(array('data' => $params_data), array('task' => 'add-item'));
                                    if ($id) {
                                        $this->getServiceLocator()->get('Admin\Model\ContractTable')->saveItem(array('item' => $contract, 'data' => array('id' => $contract['id'], 'fee' => $fee, 'ghtk_code' => $this->_params['data']['ghtk_code'])), array('task' => 'update-ship-ext'));
                                        echo 'Hoàn thành';
                                    }
                                } else {
                                    echo 'Tồn tại';
                                }
                            } else {
                                echo 'Sai định dạng ngày';
                            }
//                        }
                    }
                } else {
                    echo 'Nhập mã vận đơn';
                }
                return $this->response;
            }
        } else {
            if ($this->getRequest()->isPost()) {
                $myForm->setData($this->_params['data']);
                if ($myForm->isValid()) {
                    if (!empty($this->_params['data']['file_import']['tmp_name'])) {
                        $upload = new \ZendX\File\Upload();
                        $file_import = $upload->uploadFile('file_import', PATH_FILES . '/import/', array());
                    }
                    $viewModel->setVariable('file_import', $file_import);
                    $viewModel->setVariable('import', true);

                    require_once PATH_VENDOR . '/Excel/PHPExcel/IOFactory.php';
                    $objPHPExcel = \PHPExcel_IOFactory::load(PATH_FILES . '/import/' . $file_import);

                    $sheetData = $objPHPExcel->getActiveSheet(1)->toArray(null, true, true, true);
                    $viewModel->setVariable('sheetData', $sheetData);
                }
            }
        }

        return $viewModel;
    }

    // Đối soát COD
    public function importAction()
    {
        $myForm = new \Admin\Form\Contract\Import($this->getServiceLocator(), $this->_params);
        $myForm->setInputFilter(new \Admin\Filter\Contract\Import($this->_params));
        $this->_viewModel['caption'] = 'Đối soát COD';
        $this->_viewModel['myForm'] = $myForm;
        $viewModel = new ViewModel($this->_viewModel);
        $date_format = new \ZendX\Functions\Date();
        $number = new \ZendX\Functions\Number();

        if ($this->getRequest()->isXmlHttpRequest()) {
            if ($this->getRequest()->isPost()) {
                if (!empty($this->_params['data']['ghtk_code'])) {
                    $contract = $this->getServiceLocator()->get('Admin\Model\ContractTable')->getItem(array('ghtk_code' => $this->_params['data']['ghtk_code']), array('task' => 'ghtk-code'));
                    if (empty($contract)) {
                        $contract = $this->getServiceLocator()->get('Admin\Model\ContractTable')->getItem(array('code' => $this->_params['data']['code']), array('task' => 'by-code'));
                    }
                    if (empty($contract)) {
                        echo json_encode(array(
                            'status' => 1,
                            'data' => [],
                            'message' => 'Mã vận đơn không tồn tại',
                        ));
                        return $this->response;
                    } else {
                        $date_cod = $date_format->formatToView($this->_params['data']['date']);
                        $check_date = $date_format->check_date_format_to_data($date_cod);
                        if ($check_date == false) {
                            echo json_encode(array(
                                'status' => 1,
                                'data' => [],
                                'message' => 'Sai định dạng ngày',
                            ));
                            return $this->response;
                        }

                        $date = $date_format->formatToData($this->_params['data']['date'], 'Y-m-d');
                        $cod = $number->formatToData($this->_params['data']['cod']);
                        $cod_can_thu = ($contract['price_total'] + $contract['fee_other']) - ($contract['paid_cash'] + $contract['paid_transfer'] + $contract['discount']);
                        if ($cod != $cod_can_thu) {
                            echo json_encode(array(
                                'status' => 2,
                                'data' => array(
                                    'price_owed' => number_format($cod_can_thu),
                                    'compare' => number_format($cod - $cod_can_thu)
                                ),
                                'message' => 'Khiếu lại',
                            ));
                            return $this->response;
                        }

                        $check_exist = $this->getServiceLocator()->get('Admin\Model\ContractCodTable')->countItem(['ssFilter' => ['filter_date' => $date, 'filter_contract_id' => $contract['id']]], array('task' => 'list-item'));
                        if ($check_exist == 0) {
                            $connection = $this->getConnection();
                            $connection->beginTransaction();
                            # tạo lịch sử cod
                            $params_data = array(
                                'contract_id' => $contract['id'],
                                'date' => $date,
                                'cod' => $cod,
                            );
                            $id = $this->getServiceLocator()->get('Admin\Model\ContractCodTable')->saveItem(array('data' => $params_data), array('task' => 'add-item'));
                            if ($id) {
                                # tạo phiếu thu cho khách hàng
                                $customer_id = $contract['contact_id'];
                                $count_debt = $this->getServiceLocator()->get('Admin\Model\CustomerDebtTable')->countItem(array('ssFilter' => array('filter_customer_id' => $customer_id)), array('task' => 'list-item'));
                                if ($count_debt > 0) {
                                    $paginator = array(
                                        'currentPageNumber' => 1,
                                        'itemCountPerPage' => 1
                                    );
                                    $list_debt = $this->getServiceLocator()->get('Admin\Model\CustomerDebtTable')->listItem(array('ssFilter' => array('filter_customer_id' => $customer_id), 'paginator' => $paginator), array('task' => 'list-item'));
                                    $list_debt = $list_debt->toArray();
                                    $ucdebt = $list_debt[0];
                                    $old_debt = $ucdebt['new_debt'];
                                } else {
                                    $contact_item = $this->getServiceLocator()->get('Admin\Model\ContactTable')->getItem(array('id' => $customer_id));
                                    $old_debt = $contact_item['amount_owed'];
                                }

                                $paid_cash = 0;
                                $paid_transfer = $cod;
                                $new_debt = $old_debt - ($paid_cash + $paid_transfer);
                                $data_debt = array(
                                    'customer_id' => $customer_id,
                                    'type' => THU,
                                    'inventory_id' => $contract['inventory_id'],
                                    'price_total' => 0,
                                    'discount' => 0,
                                    'paid_cash' => $paid_cash,
                                    'paid_transfer' => $paid_transfer,
                                    'old_debt' => $old_debt,
                                    'new_debt' => $new_debt,
                                    'state' => NEW_STATUS,
                                    'category' => 'khach-tra-tien-mua-hang',
                                    'note' => "Thanh toán đơn hàng ".$contract['code'],
                                    'date' => $date,
                                    'cod_status' => 1,
                                );
                                $result = $this->getServiceLocator()->get('Admin\Model\CustomerDebtTable')->saveItem(array('data' => $data_debt), array('task' => 'add-item'));

                                # Tạo phân bổ cho đơn hàng từ phiếu thu
                                # tạo phân bổ
                                $data_customer_debt_detail = array(
                                    'contract_id'       => $contract['id'],
                                    'customer_debt_id'  => $result,
                                    'price'             => $cod,
                                );
                                $this->getServiceLocator()->get('Admin\Model\CustomerDebtDetailTable')->saveItem(array('data' => $data_customer_debt_detail), array('task' => 'add-item'));
                                # thêm giá trị vào đơn hàng
                                $data_contract_update = array(
                                    'id' => $contract['id'],
                                    'paid' => $contract['paid'] + $cod,
                                );
                                $this->getServiceLocator()->get('Admin\Model\ContractTable')->saveItem(array('data' => $data_contract_update), array('task' => 'update-item'));


                                echo json_encode(array(
                                    'status' => 3,
                                    'data' => array(
                                        'price_owed' => number_format($cod),
                                        'compare' => number_format($cod - $cod_can_thu)
                                    ),
                                    'message' => 'Đối soát thành công',
                                ));

                            }

                            $connection->commit();
                        } else {
                            echo json_encode(array(
                                'status' => 1,
                                'data' => [],
                                'message' => 'Tồn tại',
                            ));
                            return $this->response;
                        }


//                        $cod_ghtk = (int)str_replace(',', '', $this->_params['data']['cod']);
//                        $price_owed = (int)$contract['price_owed'];
//                        $price_reduce_sale = (int)$contract['price_reduce_sale'];
//                        if (($price_owed - $price_reduce_sale) != $cod_ghtk) {
//                            $this->getServiceLocator()->get('Admin\Model\ContractTable')->saveItem(array('item' => $contract, 'data' => array('id' => $contract['id'], 'status_acounting_id' => 'khieu-lai', 'price_paid' => $cod_ghtk)), array('task' => 'compare-order'));
//                            echo json_encode(array(
//                                'status' => 2,
//                                'data' => array(
//                                    'price_owed' => number_format($price_owed),
//                                    'price_reduce_sale' => number_format($price_reduce_sale),
//                                    'compare' => number_format($price_owed - $price_reduce_sale)
//                                ),
//                                'message' => 'Khiếu lại',
//                            ));
//                        } else {
//                            $this->getServiceLocator()->get('Admin\Model\ContractTable')->saveItem(array('item' => $contract, 'data' => array('id' => $contract['id'], 'status_acounting_id' => 'da-doi-soat', 'price_paid' => $cod_ghtk)), array('task' => 'compare-order'));
//                            echo json_encode(array(
//                                'status' => 3,
//                                'data' => array(
//                                    'price_owed' => number_format($price_owed),
//                                    'price_reduce_sale' => number_format($price_reduce_sale),
//                                    'compare' => number_format($price_owed - $price_reduce_sale)
//                                ),
//                                'message' => 'Đối soát thành công',
//                            ));
//                        }
                    }
                } else {
                    echo json_encode(array(
                        'status' => 1,
                        'data' => [],
                        'message' => 'Mã vận đơn không tồn tại',
                    ));
                }
                return $this->response;
            }
        } else {
            if ($this->getRequest()->isPost()) {
                $myForm->setData($this->_params['data']);
                if ($myForm->isValid()) {
                    if (!empty($this->_params['data']['file_import']['tmp_name'])) {
                        $upload = new \ZendX\File\Upload();
                        $file_import = $upload->uploadFile('file_import', PATH_FILES . '/import/', array());
                    }
                    $viewModel->setVariable('file_import', $file_import);
                    $viewModel->setVariable('import', true);

                    require_once PATH_VENDOR . '/Excel/PHPExcel/IOFactory.php';
                    $objPHPExcel = \PHPExcel_IOFactory::load(PATH_FILES . '/import/' . $file_import);

                    $sheetData = $objPHPExcel->getActiveSheet(1)->toArray(null, true, true, true);
                    $viewModel->setVariable('sheetData', $sheetData);
                }
            }
        }

        return $viewModel;
    }

    // Chạy xuất hàng vat
    public function runInvoicedAction()
    {
        $this->_params['ssFilter']['filter_invoiced'] = 1;
        $this->_params['ssFilter']['order_by'] = 'date_invoice';
        $this->_params['ssFilter']['order'] = 'ASC';
        $contracts = $this->getTable()->listItem($this->_params, array('task' => 'list-item', 'paginator' => false));
        $connection = $this->getConnection();

        foreach ($contracts as $contract) {
            $connection->beginTransaction();

            # thêm phiếu xuất vat cho xuất nhập vat
            $contract_detail = $this->getServiceLocator()->get('Admin\Model\ContractDetailTable')->listItem(array('contract_id' => $contract['id']), array('task' => 'list-ajax'));
            $_SAN5CHO = $_SAN7CHO = 0;

            foreach ($contract_detail as $key => $item) {
                $vat_item = $this->getServiceLocator()->get('Admin\Model\WarehouseVatDetailTable')->getItem(array('contract_detail_id' => $item['id']), array('task' => 'search'));
                # nếu đã tạo rồi thì không tạo nữa
                if (empty($vat_item)) {
                    $number = $item['numbers'] - $item['numbers_return'];

                    # tính tổng số lượng xe 5 cho xe 7 chỗ.
                    $first_code = explode("-", $item['products_code'])[0];
                    if ($first_code == 'SAN5CHO') {
                        $_SAN5CHO += $number;
                    }
                    if ($first_code == 'SAN7CHO') {
                        $_SAN7CHO += $number;
                    }

                    if ($number > 0) {
                        $ssFilter = array(
                            'filter_sale_branch_id' => $item['sale_branch_id'],
                            'filter_products_id' => $item['product_id']
                        );
                        $quantity_begin = 0;
                        $count_products_vat = $this->getServiceLocator()->get('Admin\Model\WarehouseVatDetailTable')->countItem(array('ssFilter' => $ssFilter), array('task' => 'list-item'));
                        if ($count_products_vat > 0) {
                            $products_vat = $this->getServiceLocator()->get('Admin\Model\WarehouseVatDetailTable')->listItem(array('ssFilter' => $ssFilter), array('task' => 'list-item', 'paginator' => false))->toArray();
                            $pr_item = $products_vat[0];
                            $quantity_begin = $pr_item['quantity_end'];
                        }

                        $data_vat = array(
                            'quantity' => $number,
                            'quantity_begin' => $quantity_begin,
                            'quantity_end' => $quantity_begin - $number,
                            'products_id' => $item['product_id'],
                            'contract_detail_id' => $item['id'],
                            'type' => 'out',
                            'note' => '',

                            'contract_code' => $contract['code'],
                            'contract_id' => $contract['id'],
                            'sale_branch_id' => $contract['sale_branch_id'],
                            'user_id' => $contract['created_by'],
                            'created' => $contract['date_invoice'],
                            'created_by' => $contract['created_by'],
                        );
                        $this->getServiceLocator()->get('Admin\Model\WarehouseVatDetailTable')->saveItem(array('data' => $data_vat), array('task' => 'add-item'));
                    }
                }
            }
            # thêm bản ghi vat tổng hợp cho xe 5 chỗ
            if ($_SAN5CHO > 0) {
                $pro5 = $this->getServiceLocator()->get('Admin\Model\ProductsTable')->getItem(array('code' => 'SAN5CHO'), array('task' => 'code'));
                $ssFilter = array(
                    'filter_sale_branch_id' => $contract['sale_branch_id'],
                    'filter_products_code' => 'SAN5CHO'
                );
                $paginator = array(
                    'currentPageNumber' => 1,
                    'itemCountPerPage' => 1
                );
                $quantity_begin = 0;
                $count_products_vat = $this->getServiceLocator()->get('Admin\Model\WarehouseVatDetailTable')->countItem(array('ssFilter' => $ssFilter), array('task' => 'list-item'));
                if ($count_products_vat > 0) {
                    $products_vat = $this->getServiceLocator()->get('Admin\Model\WarehouseVatDetailTable')->listItem(array('ssFilter' => $ssFilter, 'paginator' => $paginator), array('task' => 'list-item'))->toArray();
                    $pr_item = $products_vat[0];
                    $quantity_begin = $pr_item['quantity_end'];
                }

                $data_vat_5 = array(
                    'quantity' => $_SAN5CHO,
                    'quantity_begin' => $quantity_begin,
                    'quantity_end' => $quantity_begin - $_SAN5CHO,
                    'products_id' => $pro5['id'],
                    'type' => 'out',
                    'note' => '',

                    'contract_code' => $contract['code'],
                    'contract_id' => $contract['id'],
                    'sale_branch_id' => $contract['sale_branch_id'],
                    'user_id' => $contract['created_by'],
                    'created' => $contract['date_invoice'],
                    'created_by' => $contract['created_by'],
                );
                $this->getServiceLocator()->get('Admin\Model\WarehouseVatDetailTable')->saveItem(array('data' => $data_vat_5), array('task' => 'add-item'));
            }
            # thêm bản ghi vat tổng hợp cho xe 7 chỗ
            if ($_SAN7CHO > 0) {
                $pro5 = $this->getServiceLocator()->get('Admin\Model\ProductsTable')->getItem(array('code' => 'SAN7CHO'), array('task' => 'code'));
                $ssFilter = array(
                    'filter_sale_branch_id' => $contract['sale_branch_id'],
                    'filter_products_code' => 'SAN7CHO'
                );
                $paginator = array(
                    'currentPageNumber' => 1,
                    'itemCountPerPage' => 1
                );
                $quantity_begin = 0;
                $count_products_vat = $this->getServiceLocator()->get('Admin\Model\WarehouseVatDetailTable')->countItem(array('ssFilter' => $ssFilter), array('task' => 'list-item'));
                if ($count_products_vat > 0) {
                    $products_vat = $this->getServiceLocator()->get('Admin\Model\WarehouseVatDetailTable')->listItem(array('ssFilter' => $ssFilter, 'paginator' => $paginator), array('task' => 'list-item'))->toArray();
                    $pr_item = $products_vat[0];
                    $quantity_begin = $pr_item['quantity_end'];
                }

                $data_vat_7 = array(
                    'quantity' => $_SAN7CHO,
                    'quantity_begin' => $quantity_begin,
                    'quantity_end' => $quantity_begin - $_SAN7CHO,
                    'products_id' => $pro5['id'],
                    'type' => 'out',
                    'note' => '',

                    'contract_code' => $contract['code'],
                    'contract_id' => $contract['id'],
                    'sale_branch_id' => $contract['sale_branch_id'],
                    'user_id' => $contract['created_by'],
                    'created' => $contract['date_invoice'],
                    'created_by' => $contract['created_by'],
                );
                $this->getServiceLocator()->get('Admin\Model\WarehouseVatDetailTable')->saveItem(array('data' => $data_vat_7), array('task' => 'add-item'));
            }
            $connection->commit();
        }

        $this->goRoute(array('action' => 'index'));
    }

    // Thêm giảm trừ doanh thu
    public function editReduceAction() {
        $myForm = new \Admin\Form\Contract\EditReduce($this->getServiceLocator(), $this->_params);
        $number = new \ZendX\Functions\Number();
        $id = $this->_params['data']['id'];


        if(!empty($id)) {
            $contract = $this->getServiceLocator()->get('Admin\Model\ContractTable')->getItem(array('id' => $id));
            $myForm->setData($contract);

            $curent_user = $this->_userInfo->getUserInfo();
            $permission_ids = explode(',', $curent_user['permission_ids']);
            $check_viettel = !in_array(REDUCE, $permission_ids) && !in_array(SYSTEM, $permission_ids) && $contract['unit_transport'] !== 'viettel';

            if($contract['lock'] || $check_viettel){
                return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'lock', 'type' => 'modal'));
            }
        } else {
            return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'not-found', 'type' => 'modal'));
        }

        if($this->getRequest()->isPost()){
            if($this->_params['data']['modal'] == 'success') {
                $myForm->setInputFilter(new \Admin\Filter\Contract\EditReduce($this->_params));
                $myForm->setData($this->_params['data']);
                $connection = $this->getConnection();

                if($myForm->isValid()){
                    $this->_params['data'] = $myForm->getData(FormInterface::VALUES_AS_ARRAY);
                    $this->_params['item'] = $contract;
                    ##### begin #####
                    $connection->beginTransaction();
                    # thêm giảm trừ dt
                    $this->getServiceLocator()->get('Admin\Model\ContractTable')->saveItem($this->_params, array('task' => 'update-reduce'));

                    # Sửa phiếu thu chi khách hàng
                    $debt_item_old = $this->getServiceLocator()->get('Admin\Model\CustomerDebtTable')->getItem(array('orders_id' => $id), array('task' => 'type-id'));

                    $discount = $number->formatToData($contract['discount']);
                    $paid_cash = $number->formatToData($contract['paid_cash']);
                    $paid_transfer = $number->formatToData($contract['paid_transfer']);
                    $price_reduce_sale = $number->formatToData($this->_params['data']['price_reduce_sale']); # giảm trừ doanh thu

                    $fee_other = $number->formatToData($contract['fee_other']);

                    $price_total = $contract['price_total'] + $fee_other - $price_reduce_sale;
                    $new_debt = $debt_item_old->old_debt - ($discount + $paid_cash + $paid_transfer - $price_total);
                    $data_debt = array(
                        'id' => $debt_item_old->id,
                        'price_total' => -$price_total,
                        'discount' => $discount,
                        'paid_cash' => $paid_cash,
                        'paid_transfer' => $paid_transfer,
                        'new_debt' => $new_debt,
                    );
                    $this->getServiceLocator()->get('Admin\Model\CustomerDebtTable')->saveItem(array('data' => $data_debt, 'item' => $debt_item_old), array('task' => 'edit-item'));


                    $connection->commit();
                    ##### end #####

                    $this->flashMessenger()->addSuccessMessage('Cập nhật dữ liệu thành công');
                    echo 'success';
                    return $this->response;
                }
            } else {
                $myForm->setData($this->_params['data']);
            }
        } else {
            return $this->redirect()->toRoute('routeAdmin/default', array('controller' => 'notice', 'action' => 'not-found'));
        }

        $this->_viewModel['myForm']     = $myForm;
        $this->_viewModel['contract']   = $contract;
        $this->_viewModel['caption']    = 'Giảm trừ doanh thu';

        $viewModel = new ViewModel($this->_viewModel);
        $viewModel->setTerminal(true);

        return $viewModel;
    }

    // Thêm tiền hỗ trợ ship
    public function editShippingFeeAction() {
        $myForm = new \Admin\Form\Contract\ShippingFee($this->getServiceLocator(), $this->_params);

        if(!empty($this->_params['data']['id'])) {
            $contract = $this->getServiceLocator()->get('Admin\Model\ContractTable')->getItem(array('id' => $this->_params['data']['id']));
            $myForm->setData($contract);
            if($contract['lock']){
                return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'lock', 'type' => 'modal'));
            }
        } else {
            return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'not-found', 'type' => 'modal'));
        }

        if($this->getRequest()->isPost()){
            if($this->_params['data']['modal'] == 'success') {
                $myForm->setInputFilter(new \Admin\Filter\Contract\ShippingFee($this->_params));
                $myForm->setData($this->_params['data']);

                if($myForm->isValid()){
                    $this->_params['data'] = $myForm->getData(FormInterface::VALUES_AS_ARRAY);
                    $this->_params['item'] = $contract;
                    $this->getServiceLocator()->get('Admin\Model\ContractTable')->saveItem($this->_params, array('task' => 'update-shipping-fee'));
                    $this->flashMessenger()->addSuccessMessage('Cập nhật dữ liệu thành công');
                    echo 'success';
                    return $this->response;
                }
            } else {
                $myForm->setData($this->_params['data']);
            }
        } else {
            return $this->redirect()->toRoute('routeAdmin/default', array('controller' => 'notice', 'action' => 'not-found'));
        }

        $this->_viewModel['myForm']     = $myForm;
        $this->_viewModel['contract']   = $contract;
        $this->_viewModel['caption']    = 'Thêm tiền hỗ trợ ship';

        $viewModel = new ViewModel($this->_viewModel);
        $viewModel->setTerminal(true);

        return $viewModel;
    }

    // Đẩy đơn sang viettel
    public function sendViettelPostAction()
    {
        $id_viettel_key = $this->params('id');
        if (!empty($id_viettel_key)) {
            $ditem = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->getItem(array('id' => $id_viettel_key));
            $viettel_key = $ditem->alias;
            if (!empty($viettel_key)) {
//                $this->updateToken($viettel_key);
                $myForm = new \Admin\Form\Contract\SendViettelPost($this, array('token' => $viettel_key));

                $this->_viewModel['myForm'] = $myForm;
                $this->_viewModel['caption'] = 'Đẩy đơn hàng sang Viettel Post bằng tài khoản: ' . $ditem->name;

                if ($this->getRequest()->isPost()) {
                    if ($this->_params['data']['modal'] == 'success') {
                        $myForm->setInputFilter(new \Admin\Filter\Contract\SendViettelPost(array('data' => $this->_params['data'],)));
                        $myForm->setData($this->_params['data']);
                        if ($myForm->isValid()) {
                            $locations = $this->getServiceLocator()->get('Admin\Model\LocationsTable')->listItem(null, array('task' => 'cache'));

                            $list_data_id = json_decode($this->_params['data']['list_data_id'], true);
                            $groupaddressId = $this->_params['data']['groupaddressId'];
                            $inventorys = json_decode($this->viettelpost('/user/listInventory', [], 'GET', $viettel_key), true);
                            $inventory_item = [];
                            if (isset($inventorys['data'])) {
                                foreach ($inventorys['data'] as $ki => $vi) {
                                    if ($vi['groupaddressId'] == $groupaddressId) {
                                        $inventory_item = $vi;
                                        break;
                                    }
                                }
                            }

                            $listData_ghtk = [];
                            foreach ($list_data_id as $id) {
                                $contract = $this->getServiceLocator()->get('Admin\Model\ContractTable')->getItem(array('id' => $id['id']));
                                if (empty($contract['ghtk_code'])) {
                                    $products = [];
                                    $total_weight = 0;
                                    $list_name = [];
                                    $contract['options'] = unserialize($contract['options'])['product'];
                                    foreach ($contract['options'] as $key => $value) {
                                        $list_name[] = $value['full_name'] . ' - ' . $value['car_year'];
                                        $value['weight'] = (float)str_replace(',', '.', $value['weight']);
                                        if ($value['weight'] > 1 || count($contract['options']) == 1) {
                                            $total_weight += $value['weight'] * 1000;
                                            $pro['PRODUCT_NAME'] = $value['full_name'] . ' - ' . $value['car_year'];
                                            $pro['PRODUCT_WEIGHT'] = $value['weight'] * 1000;
                                            $pro['PRODUCT_QUANTITY'] = $value['numbers'];
                                            $pro['PRODUCT_PRICE'] = $value['price'];
                                            $products[] = $pro;
                                        }
                                    }
                                    $order_item['ORDER_NUMBER'] = $contract['code'];
                                    $order_item['GROUPADDRESS_ID'] = $inventory_item['groupaddressId'];
                                    $order_item['SENDER_FULLNAME'] = $inventory_item['name'];
                                    $order_item['SENDER_ADDRESS'] = $inventory_item['address'];
                                    $order_item['SENDER_PHONE'] = $inventory_item['phone'];

                                    $order_item['RECEIVER_FULLNAME'] = $contract['name'];
                                    $full_address = [];
                                    $full_address[] = $contract['address'];
//                                    $full_address[] = $locations[$contract['location_town_id']]->fullname;
                                    $full_address[] = $locations[$contract['location_district_id']]->fullname;
                                    $full_address[] = $locations[$contract['location_city_id']]->fullname;
                                    $order_item['RECEIVER_ADDRESS'] = implode(', ', $full_address);
                                    $order_item['RECEIVER_PHONE'] = $contract['phone'];

                                    # Tính dịch vụ vận chuyển phù hợp
                                    $s_data = array(
                                        "SENDER_ADDRESS" => $order_item['SENDER_ADDRESS'],
                                        "RECEIVER_ADDRESS" => $order_item['RECEIVER_ADDRESS'],
                                        "PRODUCT_TYPE" => "HH",
                                        "PRODUCT_WEIGHT" => $total_weight,
                                        "PRODUCT_PRICE" => $contract['price_total'] - $contract['price_deposits'],
                                        "MONEY_COLLECTION" => $contract['price_total'] - $contract['price_deposits'],
                                        "TYPE" => 1
                                    );
                                    $services = json_decode($this->viettelpost('/order/getPriceAllNlp', $s_data, 'POST', $viettel_key), true)['RESULT'];
                                    $order_service = '';
                                    $gia_cuoc = 1000000000;
                                    foreach ($services as $ser) {
                                        if ($ser['GIA_CUOC'] < $gia_cuoc) {
                                            $gia_cuoc = $ser['GIA_CUOC'];
                                            $order_service = $ser['MA_DV_CHINH'];
                                        }
                                    }

                                    $order_item["PRODUCT_NAME"] = implode(', ', $list_name);
                                    $order_item["PRODUCT_DESCRIPTION"] = $contract['sale_note'];
                                    $order_item["PRODUCT_QUANTITY"] = $contract['total_number_product'];
                                    $order_item["PRODUCT_PRICE"] = $contract['price_total'];
                                    $order_item["PRODUCT_WEIGHT"] = $total_weight;
                                    $order_item["PRODUCT_LENGTH"] = 0;
                                    $order_item["PRODUCT_WIDTH"] = 0;
                                    $order_item["PRODUCT_HEIGHT"] = 0;
                                    $order_item["ORDER_PAYMENT"] = $contract['fee_type'] == 'seller' ? 3 : 2; # 3 người bán trả, 2 người mua trả
                                    $order_item["ORDER_SERVICE"] = $order_service;
                                    $order_item["PRODUCT_TYPE"] = "HH";
                                    $order_item["ORDER_SERVICE_ADD"] = null;
                                    $order_item["ORDER_NOTE"] = $contract['ghtk_note'];
                                    $order_item["MONEY_COLLECTION"] = $contract['price_total'] - $contract['price_deposits'];
                                    $order_item["EXTRA_MONEY"] = 0;
                                    $order_item["CHECK_UNIQUE"] = true;
                                    $order_item["PRODUCT_DETAIL"] = $products;

                                    $listData_ghtk[$contract['id']] = $order_item;
                                }
                            }
                            # thực hiện đẩy đơn sang vtp
                            foreach ($listData_ghtk as $key => $value) {
                                $result = $this->viettelpost('/order/createOrderNlp', $value, 'POST', $viettel_key);
                                $res = json_decode($result, true);

                                if ($res['status'] == 200 and $res['error'] == false) {
                                    $contract_code_success[] = $value['ORDER_NUMBER'];
                                    $arrParam['id'] = $key;
                                    $arrParam['ghtk_code'] = $res['data']['ORDER_NUMBER'];
                                    $arrParam['ghtk_result'] = $res['data'];
                                    $arrParam['unit_transport'] = 'viettel';
                                    $arrParam['token'] = $viettel_key;
                                    $this->getServiceLocator()->get('Admin\Model\ContractTable')->updateItem(array('data' => $arrParam), array('task' => 'update-ghtk'));
                                } else {
                                    $contract_code_error[] = 'Đơn số : ' . $value['ORDER_NUMBER'] . ' gặp lỗi do ' . $res['message'];
                                }
                            }

                            if (!empty($contract_code_success)) {
                                $this->flashMessenger()->addSuccessMessage('Các đơn đã đẩy thành công sang Viettel Post ' . implode(', ', $contract_code_success));
                            }
                            if (!empty($contract_code_error)) {
                                $this->flashMessenger()->addErrorMessage('Chưa đẩy thành công ' . implode(', ', $contract_code_error));
                            }

                            echo 'success';
                            return $this->response;
                        }
                    }
                }
            }
        }
        $viewModel = new ViewModel($this->_viewModel);
        $viewModel->setTerminal(true);

        return $viewModel;
    }

//    // Danh sách đơn hàng giục đơn
//    public function indexShippingAction() {
//        $ssFilter = new Container(__CLASS__.'shipping');
//        // Phân quyền view
//        $curent_user = $this->_userInfo->getUserInfo();
//        $permission_ids = explode(',', $curent_user['permission_ids']);
//        if(!in_array(SYSTEM, $permission_ids) && !in_array(ADMIN, $permission_ids) && !in_array(MANAGER, $permission_ids)){
//            if(in_array(GDCN, $permission_ids) || in_array(SALEADMIN, $permission_ids)){
//                $this->_params['ssFilter']['filter_sale_branch'] = $curent_user['sale_branch_id'];
//                $ssFilter->filter_sale_branch = $curent_user['sale_branch_id'];
//            }
//            elseif (in_array(CHECK_MANAGER_LEADER, $permission_ids)){
////                $this->_params['ssFilter']['filter_sale_branch'] = $curent_user['sale_branch_id'];
////                $this->_params['ssFilter']['filter_sale_group'] = $curent_user['sale_group_id'];
////                $ssFilter->filter_sale_branch = $curent_user['sale_branch_id'];
////                $ssFilter->filter_sale_group = $curent_user['filter_sale_group'];
//
//
//                $user_gd = $this->getServiceLocator()->get('Admin\Model\UserTable')->listItem(array('company_department_id' => 'giuc-don', 'sale_group_id' => $curent_user['sale_group_id']), array('task' => 'list-user-department'));
//                $user_gd_arr = [];
//                foreach($user_gd as $uitem){
//                    $user_gd_arr[] = $uitem['id'];
//                }
//                $this->_params['ssFilter']['filter_gd_ids'] = $user_gd_arr;
//            }
//            else{
//                $this->_params['ssFilter']['filter_delivery_id'] = $curent_user['id'];
//            }
//        }
//
//        $myForm	= new \Admin\Form\Search\Contract($this, $this->_params);
//        $myForm->setData($this->_params['ssFilter']);
//
//        $this->_viewModel['myForm']	                = $myForm;
//        $this->_viewModel['items']                  = $this->getTable()->listItem($this->_params, array('task' => 'list-item'));
//        $this->_viewModel['count']                  = $this->getTable()->countItem($this->_params, array('task' => 'list-item'));
//        $this->_viewModel['user']                   = $this->getServiceLocator()->get('Admin\Model\UserTable')->listItem(null, array('task' => 'cache'));
//        $this->_viewModel['sale_group']             = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'lists-group')), array('task' => 'cache'));
//        $this->_viewModel['sale_branch']            = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sale-branch')), array('task' => 'cache'));
//        $this->_viewModel['location_city']          = $this->getServiceLocator()->get('Admin\Model\LocationsTable')->listItem(array('level' => 1), array('task' => 'cache'));
//        $this->_viewModel['location_district']      = $this->getServiceLocator()->get('Admin\Model\LocationsTable')->listItem(array('level' => 2), array('task' => 'cache'));
//        $this->_viewModel['location_town']          = $this->getServiceLocator()->get('Admin\Model\LocationsTable')->listItem(array('level' => 3), array('task' => 'cache'));
//        $this->_viewModel['shippers']               = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'shipper')), array('task' => 'cache'));
//
//        $this->_viewModel['status_check']           = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'ghtk-status')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
//        $this->_viewModel['status_check_ghn']       = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'ghn-status')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
//        $this->_viewModel['status_check_vtp']       = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'viettel-status')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
//        $this->_viewModel['status_accounting']      = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'status-acounting')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
//        $this->_viewModel['status_sales']           = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'status')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
//        $this->_viewModel['fee_type_list']          = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'fee-type')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
//        $this->_viewModel['caption']                = 'Đơn hàng - Danh sách';
//
//        return new ViewModel($this->_viewModel);
//    }
//
//    // Danh sách đơn hàng kế toán
//    public function indexAccountingAction() {
//        $ssFilter = new Container(__CLASS__.'accounting');
//        // Phân quyền view
//        $curent_user = $this->_userInfo->getUserInfo();
//        $permission_ids = explode(',', $curent_user['permission_ids']);
//        if(!in_array(SYSTEM, $permission_ids) && !in_array(ADMIN, $permission_ids) && !in_array(MANAGER, $permission_ids)){
//            if(in_array(GDCN, $permission_ids) || in_array(SALEADMIN, $permission_ids)){
//                $this->_params['ssFilter']['filter_sale_branch'] = $curent_user['sale_branch_id'];
//                $ssFilter->filter_sale_branch = $curent_user['sale_branch_id'];
//            }
//            elseif (in_array(GROUP_SALES_LEADER, $permission_ids)){
//                $this->_params['ssFilter']['filter_sale_branch'] = $curent_user['sale_branch_id'];
//                $this->_params['ssFilter']['filter_sale_group'] = $curent_user['sale_group_id'];
//                $ssFilter->filter_sale_branch = $curent_user['sale_branch_id'];
//                $ssFilter->filter_sale_group = $curent_user['filter_sale_group'];
//            }
//            else{
//                $this->_params['ssFilter']['filter_user'] = $curent_user['id'];
//            }
//        }
//
//        $myForm	= new \Admin\Form\Search\Contract($this, $this->_params);
//        $myForm->setData($this->_params['ssFilter']);
//        $user_branch = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->getItem(['id' => $this->_params['ssFilter']['filter_sale_branch']]);
//
//        $this->_viewModel['myForm']	                = $myForm;
//        $this->_viewModel['items']                  = $this->getTable()->listItem($this->_params, array('task' => 'list-item'));
//        $this->_viewModel['count']                  = $this->getTable()->countItem($this->_params, array('task' => 'list-item'));
//        $this->_viewModel['user']                   = $this->getServiceLocator()->get('Admin\Model\UserTable')->listItem(null, array('task' => 'cache'));
//        $this->_viewModel['sale_group']             = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'lists-group')), array('task' => 'cache'));
//        $this->_viewModel['sale_branch']            = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sale-branch')), array('task' => 'cache'));
//        $this->_viewModel['location_city']          = $this->getServiceLocator()->get('Admin\Model\LocationsTable')->listItem(array('level' => 1), array('task' => 'cache'));
//        $this->_viewModel['location_district']      = $this->getServiceLocator()->get('Admin\Model\LocationsTable')->listItem(array('level' => 2), array('task' => 'cache'));
//        $this->_viewModel['location_town']          = $this->getServiceLocator()->get('Admin\Model\LocationsTable')->listItem(array('level' => 3), array('task' => 'cache'));
//        $this->_viewModel['shippers']               = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'shipper')), array('task' => 'cache'));
////        $this->_viewModel['viettelKeyList']         = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'viettel-key', 'key_ghtk_ids' => explode(',', $user_branch['key_viettel_ids']))), array('task' => 'list-all'));
////        $this->_viewModel['ghtkKeyList']            = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'ghtk-key', 'key_ghtk_ids' => explode(',', $user_branch['key_ghtk_ids']))), array('task' => 'list-all'));
////        $this->_viewModel['ghnKeyList']             = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'ghn-key', 'key_ghn_ids' => explode(',', $user_branch['key_ghn_ids']))), array('task' => 'list-all'));
//        $this->_viewModel['viettelKeyList']         = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'viettel-key')), array('task' => 'list-all'));
//        $this->_viewModel['ghtkKeyList']            = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'ghtk-key')), array('task' => 'list-all'));
//        $this->_viewModel['ghnKeyList']             = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'ghn-key')), array('task' => 'list-all'));
//
//        $this->_viewModel['status_check']           = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'ghtk-status')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
//        $this->_viewModel['status_check_ghn']       = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'ghn-status')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
//        $this->_viewModel['status_check_vtp']       = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'viettel-status')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
//        $this->_viewModel['status_accounting']      = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'status-acounting')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
//        $this->_viewModel['status_sales']           = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'status')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
//        $this->_viewModel['fee_type_list']          = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'fee-type')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
//        $this->_viewModel['caption']                = 'Đơn hàng - Danh sách';
//
//        return new ViewModel($this->_viewModel);
//    }
//
//    // Danh sách đơn hàng kế toán
//    public function indexNewAction() {
//        $ssFilter = new Container(__CLASS__.'new');
//        // Phân quyền view
//        $curent_user = $this->_userInfo->getUserInfo();
////        $permission_ids = explode(',', $curent_user['permission_ids']);
////        if(!in_array(SYSTEM, $permission_ids) && !in_array(ADMIN, $permission_ids) && !in_array(MANAGER, $permission_ids)){
////            if(in_array(GDCN, $permission_ids) || in_array(SALEADMIN, $permission_ids)){
////                $this->_params['ssFilter']['filter_sale_branch'] = $curent_user['sale_branch_id'];
////                $ssFilter->filter_sale_branch = $curent_user['sale_branch_id'];
////            }
////            elseif (in_array(GROUP_SALES_LEADER, $permission_ids)){
////                $this->_params['ssFilter']['filter_sale_branch'] = $curent_user['sale_branch_id'];
////                $this->_params['ssFilter']['filter_sale_group'] = $curent_user['sale_group_id'];
////                $ssFilter->filter_sale_branch = $curent_user['sale_branch_id'];
////                $ssFilter->filter_sale_group = $curent_user['filter_sale_group'];
////            }
////            else{
////                $this->_params['ssFilter']['filter_user'] = $curent_user['id'];
////            }
////        }
//        # chỉ lấy những đơn hàng mới có trạng thái sale là da-chot
//        $this->_params['ssFilter']['filter_status_type'] = 'status_id';
//        $this->_params['ssFilter']['filter_status'] = DA_CHOT;
//        $this->_params['ssFilter']['filter_send_ghtk'] = '-1';
//        $ssFilter->filter_status_type = 'status_id';
//        $ssFilter->filter_status = DA_CHOT;
//        $ssFilter->filter_send_ghtk = -1;
//
//        $myForm	= new \Admin\Form\Search\Contract($this, $this->_params);
//        $myForm->setData($this->_params['ssFilter']);
//
//        $this->_viewModel['myForm']	                = $myForm;
//        $this->_viewModel['items']                  = $this->getTable()->listItem($this->_params, array('task' => 'list-item'));
//        $this->_viewModel['count']                  = $this->getTable()->countItem($this->_params, array('task' => 'list-item'));
//        $this->_viewModel['user']                   = $this->getServiceLocator()->get('Admin\Model\UserTable')->listItem(null, array('task' => 'cache'));
//        $this->_viewModel['sale_group']             = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'lists-group')), array('task' => 'cache'));
//        $this->_viewModel['sale_branch']            = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sale-branch')), array('task' => 'cache'));
//        $this->_viewModel['location_city']          = $this->getServiceLocator()->get('Admin\Model\LocationsTable')->listItem(array('level' => 1), array('task' => 'cache'));
//        $this->_viewModel['location_district']      = $this->getServiceLocator()->get('Admin\Model\LocationsTable')->listItem(array('level' => 2), array('task' => 'cache'));
//        $this->_viewModel['location_town']          = $this->getServiceLocator()->get('Admin\Model\LocationsTable')->listItem(array('level' => 3), array('task' => 'cache'));
//        $this->_viewModel['shippers']               = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'shipper')), array('task' => 'cache'));
//        $this->_viewModel['viettelKeyList']         = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'viettel-key')), array('task' => 'list-all'));
//        $this->_viewModel['ghtkKeyList']            = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'ghtk-key')), array('task' => 'list-all'));
//        $this->_viewModel['ghnKeyList']             = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'ghn-key')), array('task' => 'list-all'));
//
//        $this->_viewModel['status_check']           = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'ghtk-status')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
//        $this->_viewModel['status_check_ghn']       = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'ghn-status')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
//        $this->_viewModel['status_check_vtp']       = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'viettel-status')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
//        $this->_viewModel['status_accounting']      = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'status-acounting')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
//        $this->_viewModel['status_sales']           = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'status')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
//        $this->_viewModel['fee_type_list']          = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'fee-type')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
//        $this->_viewModel['caption']                = 'Đơn hàng - Danh sách';
//
//        return new ViewModel($this->_viewModel);
//    }
//
//    // Sửa Đơn hàng
//    public function editProductAction() {
//        $dateFormat = new \ZendX\Functions\Date();
//        $numberFormat = new \ZendX\Functions\Number();
//
////        $myForm = new \Admin\Form\Contract\ContractEditKov($this->getServiceLocator(), $this->_params);
//        $myForm = new \Admin\Form\Contract($this, $this->_params);
//        if(!empty($this->params('id'))) {
//            $id = $this->params('id');
//            $contract = $this->getServiceLocator()->get('Admin\Model\ContractTable')->getItem(array('id' => $id));
//
//            $contract_options = !empty($contract['options']) ? unserialize($contract['options']) : array();
//            $contract['date'] = $dateFormat->formatToView($contract['date']);
//            $contract = array_merge($contract, $contract_options);
//
//            $contact_old = $this->getServiceLocator()->get('Admin\Model\ContactTable')->getItem(array('id' => $contract['contact_id']));
//            $myForm->setData($contract);
//            $this->_viewModel['contract']           = $contract;
//            $this->_viewModel['option_product']     = $contract_options['product'];
//        } else {
//            return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'not-found', 'type' => 'not-found'));
//        }
//
//        // nếu đon hàng đã gửi sang giao hàng tiết kiệm thì không cho sửa nữa
//        $curent_user = $this->_userInfo->getUserInfo();
//        $permission_ids = explode(',', $curent_user['permission_ids']);
//
//        if(!in_array(SYSTEM, $permission_ids) && !in_array(ADMIN, $permission_ids) && !empty($contract['send_ghtk'])){
//            return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'lock', 'type' => 'not-found'));
//        }
//
//        if($this->getRequest()->isPost()){
//            $myForm->setInputFilter(new \Admin\Filter\ContractEditKov(array('data' => $this->_params['data'], 'route' => $this->_params['route'])));
//            $myForm->setData($this->_params['data']);
//            $controlAction = $this->_params['data']['control-action'];
//            if($myForm->isValid()){
//                $this->_params['item'] = $contract;
//                $this->_params['contact_old'] = $contact_old;
//
//                $contract_product = $this->_params['data']['contract_product'];
//                $check_emty_data = true;// kiểm tra thông tin sản phẩm của đơn hàng đã đầy đủ chưa
//
//                for ($i = 0; $i < count($contract_product['product_id']); $i++ ){
//                    if(
//                        trim($contract_product['product_id'][$i]) == "" ||
//                        trim($contract_product['car_year'][$i]) == "" ||
//                        (int)trim($contract_product['length'][$i]) == 0 ||
//                        (int)trim($contract_product['width'][$i]) == 0 ||
//                        (int)trim($contract_product['height'][$i]) == 0 ||
////                        (int)trim($contract_product['price'][$i]) == 0 ||
//                        trim($contract_product['price'][$i]) == "" ||
//                        (int)trim($contract_product['numbers'][$i]) == 0
//                    )$check_emty_data = false;
//                }
//                if($check_emty_data){
//                    $contact_new = $this->getServiceLocator()->get('Admin\Model\ContactTable')->getItem(array('phone' => $this->_params['data']['phone']),['task'=>'by-phone']);
//                    if(empty($contact_new)){
//                        $contact_id_new = $this->getServiceLocator()->get('Admin\Model\ContactTable')->saveItem($this->_params,['task'=>'add-item']);
//                        $contact_new = $this->getServiceLocator()->get('Admin\Model\ContactTable')->getItem(array('id' => $contact_id_new));
//                    }
//                    $this->_params['contact_new'] = $contact_new;
//                    // Lấy ra đơn hàng chưa thành công của khách hàng đang lên đơn
//                    $contract_coincider = $this->getTable()->listItem(['phone' => $this->_params['data']['phone'], 'ghtk_status_not_success'=> true, 'not_id'=> $id], array('task' => 'list-params'))->toArray();
//                    if(!empty($contract_coincider)){
//                        $this->_params['data']['coincider_code']    = $contract_coincider[0]['code'];
//                    }
//
//                    $result = $this->getTable()->saveItem($this->_params, array('task' => 'edit-product-price'));
//                    $this->flashMessenger()->addSuccessMessage('Dữ liệu đã được cập nhật thành công');
//
//                    if ($controlAction == 'save-new') {
//                        $this->goRoute(array('action' => 'add-kov'));
//                    } else if ($controlAction == 'save') {
//                        $this->goRoute();
//                    } else {
//                        $this->goRoute();
//                    }
//                }
//                else{
//                    $this->_viewModel['check_product_id'] = 'Cần nhập đầy đủ thông tin của sản phẩm';
//                    $this->_viewModel['productList'] = $this->_params['data']['contract_product'];
//                    $this->_viewModel['total_contract_vat'] = $this->_params['data']['total_contract_vat'];
//                }
//            }
//            else {
//                $this->_viewModel['productList']  = $this->_params['data']['contract_product'];
//                $this->_viewModel['total_contract_vat']  = $this->_params['data']['total_contract_vat'];
//            }
//        }
//
//        $categories = $this->kiotviet_call(RETAILER, $this->kiotviet_token, '/categories?pageSize=100&hierachicalData=true');
//        $categories = json_decode($categories, true)['data'];
//        $this->_viewModel['categories'] = $this->getNameCat($this->addNew($categories), $result);
//
//        $this->_viewModel['myForm']	        = $myForm;
//        $this->_viewModel['caption']        = 'Cập nhật giá bán đơn hàng '.$contract['code'];
//        return new ViewModel($this->_viewModel);
//    }
//
//    // Cập nhật giá vốn sản phẩm
//    public function updatePriceCostAction() {
//        $numberFormat = new \ZendX\Functions\Number();
//        $myForm = new \Admin\Form\Contract\UpdatePriceCost($this->getServiceLocator(), $this->_params);
//
//        if(!empty($this->_params['data']['id'])) {
//            $contract = $this->getServiceLocator()->get('Admin\Model\ContractTable')->getItem(array('id' => $this->_params['data']['id']));
//            $contract_options = !empty($contract['options']) ? unserialize($contract['options']) : array();
//            $myForm->setData($contract);
//            $this->_viewModel['contract']           = $contract;
//            $this->_viewModel['option_product']     = $option_product = $contract_options['product'];
//        } else {
//            return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'not-found', 'type' => 'modal'));
//        }
//
//        if($this->getRequest()->isPost()){
//            if($this->_params['data']['modal'] == 'success') {
//                $myForm->setInputFilter(new \Admin\Filter\Contract\UpdatePriceCost($this->_params));
//                $myForm->setData($this->_params['data']);
//
//                $contract_product = $this->_params['data']['contract_product'];
//                $check_emty_data = true;// kiểm tra thông tin sản phẩm của đơn hàng đã đầy đủ chưa
//
//                if($myForm->isValid()){
//                    $data_tm = [];
//                    for ($i = 0; $i < count($contract_product['product_id']); $i++ ){
//                        $data_tm[$contract_product['product_id'][$i]]['cost']       = $numberFormat->formatToData($contract_product['cost'][$i]);
//                        $data_tm[$contract_product['product_id'][$i]]['cost_new']   = $numberFormat->formatToData($contract_product['cost_new'][$i]);
//                        if(trim($contract_product['cost'][$i]) == "" || trim($contract_product['cost_new'][$i]) == "")
//                        {
//                            $check_emty_data = false;
//                        }
//                    }
//                    if($check_emty_data) {
//                        foreach($option_product as $key => $value){
//                            $option_product[$key]['cost']               =  $data_tm[$value['product_id']]['cost'];
//                            $option_product[$key]['cost_new']           =  $data_tm[$value['product_id']]['cost_new'];
//                            $option_product[$key]['capital_default']    =  $data_tm[$value['product_id']]['cost'] + $data_tm[$value['product_id']]['cost_new'];
//                        }
//                        $data_update = array(
//                            'id' => $contract['id'],
//                            'options' => array('product' => $option_product)
//                        );
//
//
//                        $this->_params['item'] = $contract;
//                        $this->getServiceLocator()->get('Admin\Model\ContractTable')->saveItem(array('data' => $data_update), array('task' => 'update-item'));
//                        $this->flashMessenger()->addSuccessMessage('Cập nhật dữ liệu thành công');
//                        echo 'success';
//                        return $this->response;
//                    }
//                    else{
//                        $this->_viewModel['check_product_id'] = 'Cần nhập đầy đủ thông tin của sản phẩm';
//                        $this->_viewModel['productList'] = $this->_params['data']['contract_product'];
//                    }
//                }
//            }
//        } else {
//            return $this->redirect()->toRoute('routeAdmin/default', array('controller' => 'notice', 'action' => 'not-found'));
//        }
//
//        $this->_viewModel['myForm']     = $myForm;
//        $this->_viewModel['contract']   = $contract;
//        $this->_viewModel['data']       = $this->_params['data'];
//        $this->_viewModel['caption']    = 'Cập nhật giá vốn';
//
//        $viewModel = new ViewModel($this->_viewModel);
//        $viewModel->setTerminal(true);
//
//        return $viewModel;
//    }
//
//    // Xem chi tiết Đơn hàng
//    public function viewAction() {
//        if(!empty($this->_params['data']['id'])) {
//            $item = $this->getServiceLocator()->get('Admin\Model\ContractTable')->getItem(array('id' => $this->_params['data']['id']));
//        } else {
//            return $this->redirect()->toRoute('routeAdmin/default', array('controller' => 'notice', 'action' => 'not-found'));
//        }
//
//        $notifi = $this->getServiceLocator()->get('Admin\Model\NotifiTable')->getItem(array('link' => $this->_params['data']['id']), array('task' => 'link'));
//        if(!empty($notifi)){
//            $notifi_user = $this->getServiceLocator()->get('Admin\Model\NotifiUserTable')->getItem(array('user_id' => $this->_userInfo->getUserInfo('id'), 'notifi_id' => $notifi->id), array('task' => 'notifi'));
//            if(!empty($notifi_user)){
//                $this->getServiceLocator()->get('Admin\Model\NotifiUserTable')->changeStatus(['data' => array("cid" => [$notifi_user->id], "status" => 0)], array('task' => 'change-status'));
//            }
//        }
//
//        $this->_viewModel['item']                       = $item;
//        $this->_viewModel['contact']                    = $this->getServiceLocator()->get('Admin\Model\ContactTable')->getItem(array('id' => $item['contact_id']));
//        $this->_viewModel['user']                       = $this->getServiceLocator()->get('Admin\Model\UserTable')->listItem(null, array('task' => 'cache'));
//        $this->_viewModel['sale_group']                 = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'lists-group')), array('task' => 'cache'));
//        $this->_viewModel['sale_branch']                = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sale-branch')), array('task' => 'cache'));
//        $this->_viewModel['sale_history_action']        = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sale-history-action')), array('task' => 'cache'));
//        $this->_viewModel['sale_history_result']        = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sale-history-result')), array('task' => 'cache'));
//        $this->_viewModel['sale_source_group']          = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sale-source-group')), array('task' => 'cache'));
//        $this->_viewModel['sale_source_known']          = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sale-source-known')), array('task' => 'cache'));
//        $this->_viewModel['sale_contact_type']          = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sale-contact-type')), array('task' => 'cache-alias'));
//        $this->_viewModel['sale_contact_subject']       = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sale-contact-subject')), array('task' => 'cache-alias'));
//        $this->_viewModel['sale_lost']                  = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sale-lost')), array('task' => 'cache'));
//        $this->_viewModel['location_city']              = $this->getServiceLocator()->get('Admin\Model\LocationsTable')->listItem(array('level' => 1), array('task' => 'cache'));
//        $this->_viewModel['location_district']          = $this->getServiceLocator()->get('Admin\Model\LocationsTable')->listItem(array('level' => 2), array('task' => 'cache'));
//        $this->_viewModel['sex']                        = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sex')), array('task' => 'cache-alias'));
//        $this->_viewModel['bill']                       = $this->getServiceLocator()->get('Admin\Model\BillTable')->listItem(null, array('task' => 'by-contract'));
//        $this->_viewModel['bill_type']                  = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'bill-type')), array('task' => 'cache'));
//        $this->_viewModel['transport']                  = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'transport')), array('task' => 'cache'));
//        $this->_viewModel['row_seats']                  = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'row-seats')), array('task' => 'cache'));
//        $this->_viewModel['flooring']                   = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'flooring')), array('task' => 'cache'));
//        $this->_viewModel['production_department']      = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'production-department')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
//        $this->_viewModel['status']                     = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'status')), array('task' => 'cache'));
//        $this->_viewModel['production_type']            = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'production-type')), array('task' => 'cache')), array('key' => 'id', 'value' => 'object'));
//        $this->_viewModel['kovProduct']                 = $this->getServiceLocator()->get('Admin\Model\KovProductsTable')->listItem(null, array('task' => 'cache'));
//        $this->_viewModel['caption']                    = 'Chi tiết - '.$this->caption;
//        $viewModel = new ViewModel($this->_viewModel);
//        $viewModel->setTerminal(true);
//
//        return $viewModel;
//    }
//
//    // Xem nhanh Đơn hàng
//    public function quickViewAction() {
//        if(!empty($this->_params['data']['id'])) {
//            $item = $this->getServiceLocator()->get('Admin\Model\ContractTable')->getItem(array('id' => $this->_params['data']['id']));
//        } else {
//            //return $this->redirect()->toRoute('routeAdmin/default', array('controller' => 'notice', 'action' => 'not-found'));
//        }
//
//        $this->_viewModel['item']                       = $item;
//        $this->_viewModel['contact']                    = $this->getServiceLocator()->get('Admin\Model\ContactTable')->getItem(array('id' => $item['contact_id']));
//        $this->_viewModel['user']                       = $this->getServiceLocator()->get('Admin\Model\UserTable')->listItem(null, array('task' => 'cache'));
//        $this->_viewModel['sale_group']                 = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'lists-group')), array('task' => 'cache'));
//        $this->_viewModel['sale_branch']                = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sale-branch')), array('task' => 'cache'));
//        $this->_viewModel['sale_history_action']        = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sale-history-action')), array('task' => 'cache'));
//        $this->_viewModel['sale_history_result']        = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sale-history-result')), array('task' => 'cache'));
//        $this->_viewModel['sale_source_group']          = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sale-source-group')), array('task' => 'cache'));
//        $this->_viewModel['sale_contact_type']          = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sale-contact-type')), array('task' => 'cache-alias'));
//        $this->_viewModel['sale_contact_subject']       = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sale-contact-subject')), array('task' => 'cache-alias'));
//        $this->_viewModel['sale_lost']                  = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sale-lost')), array('task' => 'cache'));
//        $this->_viewModel['location_city']              = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'location-city')), array('task' => 'cache'));
//        $this->_viewModel['location_district']          = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'location-district')), array('task' => 'cache'));
//        $this->_viewModel['product_interest']           = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'product-interest')), array('task' => 'cache'));
//        $this->_viewModel['product']                    = $this->getServiceLocator()->get('Admin\Model\ProductTable')->listItem(null, array('task' => 'cache-active'));
//        $this->_viewModel['sex']                        = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sex')), array('task' => 'cache-alias'));
//        $this->_viewModel['caption']                    = 'Xem chi tiết Đơn hàng';
//
//        $viewModel = new ViewModel($this->_viewModel);
//        $viewModel->setTerminal(true);
//
//        return $viewModel;
//    }
//
//    public function quickProductAction() {
//        if(!empty($this->_params['data']['id'])) {
//            $item = $this->kiotviet_call(RETAILER, $this->kiotviet_token, '/products/'.$this->_params['data']['id']);
//        } else {
//            return $this->redirect()->toRoute('routeAdmin/default', array('controller' => 'notice', 'action' => 'not-found'));
//        }
//        $product = json_decode($item, true);
//        $inventories = $product['inventories'];
//        if(!empty($inventories)){
//            $this->_viewModel['inventories'] = $inventories;
//        }
//
//        $this->_viewModel['caption'] = 'Chi tiết sản phẩm';
//        $viewModel = new ViewModel($this->_viewModel);
//        $viewModel->setTerminal(true);
//
//        return $viewModel;
//    }
//
//    // Sửa Đơn hàng
//    public function editAction() {
//        $dateFormat = new \ZendX\Functions\Date();
//        $numberFormat = new \ZendX\Functions\Number();
//        $myForm = new \Admin\Form\Contract\Edit($this->getServiceLocator(), $this->_params);
//
//
//        if(!empty($this->_params['data']['id'])) {
//            $contract = $this->getServiceLocator()->get('Admin\Model\ContractTable')->getItem(array('id' => $this->_params['data']['id']));
//            $contract_options = !empty($contract['options']) ? unserialize($contract['options']) : array();
//            $contract = array_merge($contract, $contract_options);
//            $contract['date'] = $dateFormat->formatToView($contract['date']);
//            $contact = $this->getServiceLocator()->get('Admin\Model\ContactTable')->getItem(array('id' => $contract['contact_id']));
//            $myForm->setData($contract);
//
//            if($contract['lock']){
//                return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'lock', 'type' => 'modal'));
//            }
//        } else {
//            return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'not-found', 'type' => 'modal'));
//        }
//
//        if($this->getRequest()->isPost()){
//            if($this->_params['data']['modal'] == 'success') {
//                $myForm->setInputFilter(new \Admin\Filter\Contract\Edit($this->_params));
//                $myForm->setData($this->_params['data']);
//
//                if($myForm->isValid()){
//                    $this->_params['item'] = $contract;
//                    $this->_params['contact'] = $contact;
//
//                    $contract_product = $this->_params['data']['contract_product'];
//                    $check_emty_data = true;// kiểm tra thông tin sản phẩm của đơn hàng đã đầy đủ chưa
//                    $check_order = true; // kiểm tra đơn hàng có sản phẩm có gia bán nhỏ hơn giá niêm yết không.
//
//                    for ($i = 0; $i <= count($contract_product['product_id']) - 1; $i++ ){
//                        if(
//                            trim($contract_product['product_id'][$i]) == "" ||
//                            trim($contract_product['product_name'][$i]) == "" ||
//                            trim($contract_product['carpet_color_id'][$i]) == "" ||
//                            trim($contract_product['tangled_color_id'][$i]) == "" ||
//                            trim($contract_product['flooring_id'][$i]) == "" ||
//                            trim($contract_product['price'][$i]) == "" ||
//                            trim($contract_product['vat'][$i] == "")
//                        )$check_emty_data = false;
//
//                        // kiểm tra đơn hàng có sản phẩm nào bán giá nhỏ hơn giá niêm yết không.
//                        $listed_price = $numberFormat->formatToData(trim($contract_product['listed_price'][$i]));
//                        $pr_price = $numberFormat->formatToData(trim($contract_product['price'][$i]));
//                        if($pr_price < $listed_price){
//                            $check_order = false;
//                        }
//                    }
//
//                    // Tạo thông báo khi có sản phẩm bán sai giá niêm yết
//                    if($check_order == false){
//                        $notifi = $this->getServiceLocator()->get('Admin\Model\NotifiTable')->getItem(array('link' => $this->_params['data']['id']), array('task' => 'link'));
//                        if(!empty($notifi)){
//                            $notifi_user = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\NotifiUserTable')->listItem(array('ssFilter' => array('filter_status' => 1, 'filter_notifi_id' => $notifi->id)), array('task' => 'list-all')), array('key' => 'id', 'value' => 'id'));
//                            if(!empty($notifi_user)){
//                                $this->getServiceLocator()->get('Admin\Model\NotifiUserTable')->changeStatus(['data' => array("cid" => array_values($notifi_user), "status" => 1)], array('task' => 'change-status'));
//                            }
//                        }
//                        else{
//                            $user_notifi_branch = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\UserTable')->listItem(['data' => ['status' => 1, 'notifi' => 'branch', 'sale_branch_id' => $contract['sale_branch_id']]], array('task' => 'list-all')) , array('key' => 'id', 'value' => 'id'));
//                            $user_notifi_all    = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\UserTable')->listItem(['data' => ['status' => 1, 'notifi' => 'all']], array('task' => 'list-all')) , array('key' => 'id', 'value' => 'id'));
//                            $users_notifi       = array_merge(array_values($user_notifi_branch), array_values($user_notifi_all));
//
//                            if(count($users_notifi > 0)){
//                                $data_notifi['data'] = array(
//                                    'content' => "Đơn hàng ".$contract['code']." có sản phẩm bán giá nhỏ hơn giá niêm yết",
//                                    'link' => $contract['id'],
//                                );
//                                $notifi_id = $this->getServiceLocator()->get('Admin\Model\NotifiTable')->saveItem($data_notifi, array('task' => 'add-item'));
//                                if($notifi_id){
//                                    foreach($users_notifi as $uid){
//                                        $data_notifi_user['data'] = array(
//                                            'user_id' => $uid,
//                                            'notifi_id' => $notifi_id,
//                                        );
//                                        $this->getServiceLocator()->get('Admin\Model\NotifiUserTable')->saveItem($data_notifi_user, array('task' => 'add-item'));
//                                    }
//                                }
//                            }
//                        }
//                    }
//
//                    if($check_emty_data){
//                        $this->getServiceLocator()->get('Admin\Model\ContractTable')->saveItem($this->_params, array('task' => 'edit-item'));
//                        $this->flashMessenger()->addSuccessMessage('Cập nhật dữ liệu thành công');
//                        echo 'success';
//                        return $this->response;
//                    }
//                    else{
//                        $this->_viewModel['check_product_id'] = 'Cần nhập đầy đủ thông tin của sản phẩm';
//                    }
//                }
//            } else {
//                $myForm->setData($this->_params['data']);
//            }
//        } else {
//            return $this->redirect()->toRoute('routeAdmin/default', array('controller' => 'notice', 'action' => 'not-found'));
//        }
//
//        $this->_viewModel['myForm']         = $myForm;
//        $this->_viewModel['contract']       = $contract;
//        $this->_viewModel['contact']        = $contact;
//        $this->_viewModel['product_type']   = $this->getServiceLocator()->get('Admin\Model\ProductTable')->listItem(null, array('task' => 'cache-active'));
//
//        $this->_viewModel['carpet_color']   = $this->getServiceLocator()->get('Admin\Model\CarpetColorTable')->listItem(null, array('task' => 'cache'));
//        $this->_viewModel['tangled_color']  = $this->getServiceLocator()->get('Admin\Model\TangledColorTable')->listItem(null, array('task' => 'cache'));
//        $this->_viewModel['row_seats']      = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'row-seats')), array('task' => 'cache'));
//        $this->_viewModel['flooring']       = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'flooring')), array('task' => 'cache'));
//        $this->_viewModel['caption']        = 'Sửa Đơn hàng';
//
//        $viewModel = new ViewModel($this->_viewModel);
//        $viewModel->setTerminal(true);
//
//        return $viewModel;
//    }
//
//    // Sửa ưu đãi
//    public function editPromotionAction() {
//        $dateFormat = new \ZendX\Functions\Date();
//        $numberFormat = new \ZendX\Functions\Number();
//        $myForm = new \Admin\Form\Contract\EditPromotion($this->getServiceLocator(), $this->_params);
//
//        if(!empty($this->_params['data']['id'])) {
//            $contract = $this->getServiceLocator()->get('Admin\Model\ContractTable')->getItem(array('id' => $this->_params['data']['id']));
//            $contract_options = !empty($contract['options']) ? unserialize($contract['options']) : array();
//            $contract = array_merge($contract, $contract_options);
//            $contract['date'] = $dateFormat->formatToView($contract['date']);
//            $contact = $this->getServiceLocator()->get('Admin\Model\ContactTable')->getItem(array('id' => $contract['contact_id']));
//            $myForm->setData($contract);
//
//            if($contract['lock']){
//                return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'lock', 'type' => 'modal'));
//            }
//        } else {
//            return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'not-found', 'type' => 'modal'));
//        }
//
//        if($this->getRequest()->isPost()){
//            if($this->_params['data']['modal'] == 'success') {
//                $myForm->setInputFilter(new \Admin\Filter\Contract\EditPromotion($this->_params));
//                $myForm->setData($this->_params['data']);
//
//                if($myForm->isValid()){
//                    $this->_params['data'] = $myForm->getData(FormInterface::VALUES_AS_ARRAY);
//                    $this->_params['item'] = $contract;
//                    $this->_params['contact'] = $contact;
//
//                    // Tính lại giá tiền khi thay đổi sản phẩm
//                    $price = $numberFormat->formatToNumber($this->_params['data']['price']);
//                    $price_promotion = 0;
//                    $price_promotion_percent = $numberFormat->formatToNumber($this->_params['data']['price_promotion_percent']);
//                    $price_promotion_price = $numberFormat->formatToNumber($this->_params['data']['price_promotion_price']);
//                    $price_paid = $contract['price_paid'];
//                    $price_accrued = $contract['price_accrued'];
//
//                    if(!empty($this->_params['data']['price_promotion_percent'])) {
//                        $price_promotion = $numberFormat->formatToNumber($this->_params['data']['price_promotion_percent']) / 100 * $price;
//                    }
//                    if(!empty($this->_params['data']['price_promotion_price'])) {
//                        $price_promotion = $price_promotion + $numberFormat->formatToNumber($this->_params['data']['price_promotion_price']);
//                    }
//
//                    $price_total = $price - $price_promotion;
//                    $price_owed = $price_total - $price_paid + $price_accrued;
//
//                    $this->_params['data']['price'] = $price;
//                    $this->_params['data']['price_promotion'] = $price_promotion;
//                    $this->_params['data']['price_promotion_percent'] = $price_promotion_percent;
//                    $this->_params['data']['price_promotion_price'] = $price_promotion_price;
//                    $this->_params['data']['price_total'] = $price_total;
//                    $this->_params['data']['price_owed'] = $price_owed;
//
//                    $result = $this->getServiceLocator()->get('Admin\Model\ContractTable')->saveItem($this->_params, array('task' => 'edit-item'));
//
//                    $this->flashMessenger()->addSuccessMessage('Cập nhật dữ liệu thành công');
//                    echo 'success';
//                    return $this->response;
//                }
//            } else {
//                $myForm->setData($this->_params['data']);
//            }
//        } else {
//            return $this->redirect()->toRoute('routeAdmin/default', array('controller' => 'notice', 'action' => 'not-found'));
//        }
//
//        $this->_viewModel['myForm']     = $myForm;
//        $this->_viewModel['contract']   = $contract;
//        $this->_viewModel['caption']    = 'Sửa ưu đãi';
//
//        $viewModel = new ViewModel($this->_viewModel);
//        $viewModel->setTerminal(true);
//
//        return $viewModel;
//    }
//
//    // Sửa ghi chú
//    public function editNoteAction() {
//        $myForm = new \Admin\Form\Contract\EditNote($this->getServiceLocator(), $this->_params);
//
//        if(!empty($this->_params['data']['id'])) {
//            $contract = $this->getServiceLocator()->get('Admin\Model\ContractTable')->getItem(array('id' => $this->_params['data']['id']));
//            $contract_options = !empty($contract['options']) ? unserialize($contract['options']) : array();
//            $myForm->setData($contract_options);
//
//            if($contract['lock']){
//                return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'lock', 'type' => 'modal'));
//            }
//        } else {
//            return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'not-found', 'type' => 'modal'));
//        }
//
//        if($this->getRequest()->isPost()){
//            if($this->_params['data']['modal'] == 'success') {
//                $myForm->setInputFilter(new \Admin\Filter\Contract\EditNote($this->_params));
//                $myForm->setData($this->_params['data']);
//
//                if($myForm->isValid()){
//                    $this->_params['data'] = $myForm->getData(FormInterface::VALUES_AS_ARRAY);
//                    $this->_params['item'] = $contract;
//
//                    $this->getServiceLocator()->get('Admin\Model\ContractTable')->saveItem($this->_params, array('task' => 'update-note'));
//
//                    $this->flashMessenger()->addSuccessMessage('Cập nhật dữ liệu thành công');
//                    echo 'success';
//                    return $this->response;
//                }
//            } else {
//                $myForm->setData($this->_params['data']);
//            }
//        } else {
//            return $this->redirect()->toRoute('routeAdmin/default', array('controller' => 'notice', 'action' => 'not-found'));
//        }
//
//        $this->_viewModel['myForm']     = $myForm;
//        $this->_viewModel['contract']   = $contract;
//        $this->_viewModel['caption']    = 'Sửa ghi chú';
//
//        $viewModel = new ViewModel($this->_viewModel);
//        $viewModel->setTerminal(true);
//
//        return $viewModel;
//    }
//
//    // Khôi phục đơn hàng đã xóa
//    public function restoreAction() {
//        $myForm = new \Admin\Form\Contract\EditNote($this->getServiceLocator(), $this->_params);
//
//        if(!empty($this->_params['data']['id'])) {
//            $contract = $this->getServiceLocator()->get('Admin\Model\ContractTable')->getItem(array('id' => $this->_params['data']['id']));
//
//            if($contract['lock']){
//                return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'lock', 'type' => 'modal'));
//            }
//        } else {
//            return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'not-found', 'type' => 'modal'));
//        }
//
//        if($this->getRequest()->isPost()){
//            if($this->_params['data']['modal'] == 'success') {
//                $myForm->setInputFilter(new \Admin\Filter\Contract\EditNote($this->_params));
//                $myForm->setData($this->_params['data']);
//
//                if($myForm->isValid()){
//                    $this->_params['data'] = $myForm->getData(FormInterface::VALUES_AS_ARRAY);
//                    $this->_params['item'] = $contract;
//
//                    $this->getServiceLocator()->get('Admin\Model\ContractTable')->saveItem($this->_params, array('task' => 'show-delete'));
//
//                    $this->flashMessenger()->addSuccessMessage('Khôi phục đơn hàng thành công');
//                    echo 'success';
//                    return $this->response;
//                }
//            } else {
//                $myForm->setData($this->_params['data']);
//            }
//        } else {
//            return $this->redirect()->toRoute('routeAdmin/default', array('controller' => 'notice', 'action' => 'not-found'));
//        }
//
//        $this->_viewModel['myForm']     = $myForm;
//        $this->_viewModel['contract']   = $contract;
//        $this->_viewModel['caption']    = 'Khôi phục đơn hàng đã xóa';
//
//        $viewModel = new ViewModel($this->_viewModel);
//        $viewModel->setTerminal(true);
//
//        return $viewModel;
//    }
//
//    // cập nhật trạng thái sale (với những đơn chưa có trạng thái của các bộ phận khác mới được cập nhật).
//    public function editStatusAction() {
//        $myForm = new \Admin\Form\Contract\EditStatus($this->getServiceLocator(), $this->_params);
//
//        if(!empty($this->_params['data']['id'])) {
//            $contract = $this->getServiceLocator()->get('Admin\Model\ContractTable')->getItem(array('id' => $this->_params['data']['id']));
//            $myForm->setData($contract);
//
//            if($contract['lock']){
//                return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'lock', 'type' => 'modal'));
//            }
//        } else {
//            return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'not-found', 'type' => 'modal'));
//        }
//
//        if($this->getRequest()->isPost()){
//            if($this->_params['data']['modal'] == 'success') {
//                $myForm->setInputFilter(new \Admin\Filter\Contract\EditStatus($this->_params));
//                $myForm->setData($this->_params['data']);
//
//                if($myForm->isValid()){
//                    $this->_params['data'] = $myForm->getData(FormInterface::VALUES_AS_ARRAY);
//
//                    if(($this->_params['data']['ghtk_status'] == 3 && $contract['ghtk_status'] != 3) || $this->_params['data']['ghtk_status'] == 4 && $contract['ghtk_status'] != 4){ // trạng thái Đã lấy hàng/Đã nhập kho trên ghtk
//                        $this->updateNumberKiotviet($contract);
//                    }
//                    if(($this->_params['data']['ghtk_status'] == 5 || $this->_params['data']['ghtk_status'] == 6) && empty($contract['date_success'])) {
//                        $this->getTable()->saveItem(array('data' => array('id' => $contract['id'])), array('task' => 'update-contract-succes'));
//                    }
//
//                    if($contract['unit_transport'] == '5sauto'){
//                        $this->getTable()->updateItem($this->_params, array('task' => 'update-ghtk'));
//                        $this->flashMessenger()->addSuccessMessage('Cập nhật dữ liệu thành công');
//                    }
//                    else{
//                        $this->flashMessenger()->addSuccessMessage('Chỉ đơn hàng lẻ mới có thể cập nhật trạng thái giục đơn');
//                    }
//
//                    echo 'success';
//                    return $this->response;
//                }
//            }
//        } else {
//            return $this->redirect()->toRoute('routeAdmin/default', array('controller' => 'notice', 'action' => 'not-found'));
//        }
//
//        $this->_viewModel['myForm']     = $myForm;
//        $this->_viewModel['contract']   = $contract;
//        $this->_viewModel['caption']    = 'Sửa trạng thái giục đơn';
//
//        $viewModel = new ViewModel($this->_viewModel);
//        $viewModel->setTerminal(true);
//
//        return $viewModel;
//    }
//
//    // Cập nhật trạng thái sale
//    public function editStatusSaleAction() {
//        $myForm = new \Admin\Form\Contract\EditStatusSale($this->getServiceLocator(), $this->_params);
//
//        if(!empty($this->_params['data']['id'])) {
//            $contract = $this->getServiceLocator()->get('Admin\Model\ContractTable')->getItem(array('id' => $this->_params['data']['id']));
//            $myForm->setData($contract);
//
//            if($contract['lock']){
//                return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'lock', 'type' => 'modal'));
//            }
//        } else {
//            return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'not-found', 'type' => 'modal'));
//        }
//
//        if($this->getRequest()->isPost()){
//            if($this->_params['data']['modal'] == 'success') {
//                $myForm->setInputFilter(new \Admin\Filter\Contract\EditStatusSale($this->_params));
//                $myForm->setData($this->_params['data']);
//
//                if($myForm->isValid()){
//                    $this->_params['data'] = $myForm->getData(FormInterface::VALUES_AS_ARRAY);
//                    $this->getTable()->updateItem($this->_params, array('task' => 'update-status'));
//                    $this->flashMessenger()->addSuccessMessage('Cập nhật dữ liệu thành công');
//
//                    echo 'success';
//                    return $this->response;
//                }
//            }
//        } else {
//            return $this->redirect()->toRoute('routeAdmin/default', array('controller' => 'notice', 'action' => 'not-found'));
//        }
//
//        $this->_viewModel['myForm']     = $myForm;
//        $this->_viewModel['contract']   = $contract;
//        $this->_viewModel['caption']    = 'Sửa trạng thái sale';
//
//        $viewModel = new ViewModel($this->_viewModel);
//        $viewModel->setTerminal(true);
//
//        return $viewModel;
//    }
//
//    // Chuyển đơn hàng sang đơn hàng lẻ
//    public function convertOrderAction() {
//        $myForm = new \Admin\Form\Contract\ConvertOrder($this->getServiceLocator(), $this->_params);
//
//        if(!empty($this->_params['data']['id'])) {
//            $contract = $this->getServiceLocator()->get('Admin\Model\ContractTable')->getItem(array('id' => $this->_params['data']['id']));
//            $myForm->setData($contract);
//
////            if($contract['lock'] || $contract['ghtk_code'] || $contract['ghtk_status'] || $contract['ghtk_result']){
////                return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'lock', 'type' => 'modal'));
////            }
//        } else {
//            return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'not-found', 'type' => 'modal'));
//        }
//
//        if($this->getRequest()->isPost()){
//            if($this->_params['data']['modal'] == 'success') {
//                $myForm->setInputFilter(new \Admin\Filter\Contract\ConvertOrder($this->_params));
//                $myForm->setData($this->_params['data']);
//
//                if($myForm->isValid()){
//                    $this->_params['data'] = $myForm->getData(FormInterface::VALUES_AS_ARRAY);
//
//                    if(($this->_params['data']['ghtk_status'] == 3 && $contract['ghtk_status'] != 3) || $this->_params['data']['ghtk_status'] == 4 && $contract['ghtk_status'] != 4){ // trạng thái Đã lấy hàng/Đã nhập kho trên ghtk
//                        $this->updateNumberKiotviet($contract);
//                    }
//                    if(($this->_params['data']['ghtk_status'] == 5 || $this->_params['data']['ghtk_status'] == 6) && empty($contract['date_success'])) {
//                        $this->getTable()->saveItem(array('data' => array('id' => $contract['id'])), array('task' => 'update-contract-succes'));
//                    }
//
//                    $this->_params['item'] = $contract;
//                    $this->getServiceLocator()->get('Admin\Model\ContractTable')->saveItem($this->_params, array('task' => 'convert-order'));
//
//                    $this->check_send_zalo_notify($this->_params['data'] ,$contract);
//
//                    $this->flashMessenger()->addSuccessMessage('Cập nhật dữ liệu thành công');
//                    echo 'print';
//                    return $this->response;
//                }
//            }
//        } else {
//            return $this->redirect()->toRoute('routeAdmin/default', array('controller' => 'notice', 'action' => 'not-found'));
//        }
//
//        $this->_viewModel['myForm']     = $myForm;
//        $this->_viewModel['contract']   = $contract;
//        $this->_viewModel['data']   = $this->_params['data'];
//        $this->_viewModel['caption']    = 'Chuyển thành đơn lẻ tự giao';
//
//        $viewModel = new ViewModel($this->_viewModel);
//        $viewModel->setTerminal(true);
//
//        return $viewModel;
//    }
//
//    // Xóa Đơn hàng
//    public function deleteAction() {
//        $this->goRoute();
//        exit;
//        $item = $this->getServiceLocator()->get('Admin\Model\ContractTable')->getItem(array('id' => $this->params('id')));
//
//        if($item['lock']){
//            return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'lock'));
//        }
//
//        if(empty($item)) {
//            return $this->redirect()->toRoute('routeAdmin/default', array('controller' => 'notice', 'action' => 'not-found'));
//        }
//
//        if($this->getRequest()->isPost()) {
//            // Xóa hoa đồng
//            $this->_params['item'] = $item;
//            $this->kiotviet_call(RETAILER, $this->kiotviet_token, '/orders/' . $item['id_kov'], null, 'DELETE' );
//            // Xóa đơn hàng
////            $contract_delete = $this->getTable()->deleteItem($this->_params, array('task' => 'delete-item'));
//            // Xóa tạm thời
//            $contract_delete = $this->getTable()->deleteItem($this->_params, array('task' => 'delete-hidden'));
//
//            $this->flashMessenger()->addSuccessMessage('Xóa Đơn hàng thành công');
//
//            $this->goRoute();
//        }
//
//        $this->_viewModel['item']               = $item;
//        $this->_viewModel['contact']            = $this->getServiceLocator()->get('Admin\Model\ContactTable')->getItem(array('id' => $item['contact_id']));
//        $this->_viewModel['user']               = $this->getServiceLocator()->get('Admin\Model\UserTable')->listItem(null, array('task' => 'cache'));
//        $this->_viewModel['sale_group']         = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'lists-group')), array('task' => 'cache'));
//        $this->_viewModel['sale_branch']        = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sale-branch')), array('task' => 'cache'));
//        $this->_viewModel['sale_source_group']  = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sale-source-group')), array('task' => 'cache'));
//        $this->_viewModel['sex']                = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sex')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
//        $this->_viewModel['product']            = $this->getServiceLocator()->get('Admin\Model\ProductTable')->listItem(null, array('task' => 'cache-active'));
//        $this->_viewModel['caption']            = 'Đơn hàng - Xóa';
//        return new ViewModel($this->_viewModel);
//    }
//
//    // Xóa Đơn hàng
//    public function cancelAction() {
//        $item = $this->getServiceLocator()->get('Admin\Model\ContractTable')->getItem(array('id' => $this->params('id')));
//
//        if($item['lock'] || $item['status_id'] == DANG_DONG_GOI){
//            return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'lock'));
//        }
//        if(!empty($item['ghtk_code'])){
//            return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'lock'));
//        }
//
//        if(empty($item)) {
//            return $this->redirect()->toRoute('routeAdmin/default', array('controller' => 'notice', 'action' => 'not-found'));
//        }
//
//        if($this->getRequest()->isPost()) {
//            $this->_params['item'] = $item;
//            $a = json_decode($this->kiotviet_call(RETAILER, $this->kiotviet_token, '/orders/' . $item['id_kov'], null, 'DELETE' ), true);
//            $msg = 'Hủy sales thành công';
//            if(isset($a['responseStatus'])){
//                $msg = $a['responseStatus']['message'];
//            }
//            else{
//                $this->getTable()->deleteItem($this->_params, array('task' => 'cancel'));
//            }
//            $this->flashMessenger()->addSuccessMessage($msg);
//            $this->goRoute();
//        }
//
//        $this->_viewModel['item']               = $item;
//        $this->_viewModel['contact']            = $this->getServiceLocator()->get('Admin\Model\ContactTable')->getItem(array('id' => $item['contact_id']));
//        $this->_viewModel['user']               = $this->getServiceLocator()->get('Admin\Model\UserTable')->listItem(null, array('task' => 'cache'));
//        $this->_viewModel['sale_group']         = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'lists-group')), array('task' => 'cache'));
//        $this->_viewModel['sale_branch']        = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sale-branch')), array('task' => 'cache'));
//        $this->_viewModel['sale_source_group']  = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sale-source-group')), array('task' => 'cache'));
//        $this->_viewModel['sex']                = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sex')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
//        $this->_viewModel['product']            = $this->getServiceLocator()->get('Admin\Model\ProductTable')->listItem(null, array('task' => 'cache-active'));
//        $this->_viewModel['caption']            = 'Đơn hàng - Hủy sale';
//        return new ViewModel($this->_viewModel);
//    }
//
//    // Thêm hóa đơn
//    public function billAddAction() {
//        if(!empty($this->_params['data']['id'])) {
//            $contract   = $this->getServiceLocator()->get('Admin\Model\ContractTable')->getItem(array('id' => $this->_params['data']['id']));
//            $contact    = $this->getServiceLocator()->get('Admin\Model\ContactTable')->getItem(array('id' => $contract['contact_id']));
//            $contact['birthday_year'] = !empty($contact['birthday_year']) ? $contact['birthday_year'] : null;
//
//            if($contract['lock']){
//                return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'lock', 'type' => 'modal'));
//            }
//        } else {
//            return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'not-found', 'type' => 'modal'));
//        }
//
//        if($this->getRequest()->isPost()){
//            $myForm = new \Admin\Form\Contract\Bill($this->getServiceLocator());
//            $myForm->setData($this->_params['data']);
//
//            if($this->_params['data']['modal'] == 'success') {
//                $myForm->setInputFilter(new \Admin\Filter\Contract\Bill(array('data' => $this->_params['data'], 'contract' => $contract, 'contact' => $contact)));
//                if($myForm->isValid()){
//                    $this->_params['data']      = $myForm->getData(FormInterface::VALUES_AS_ARRAY);
//                    $this->_params['contract']  = $contract;
//                    $this->_params['contact']   = $contact;
//
//                    if(!empty($this->_params['data']['paid_price']) || !empty($this->_params['data']['accrued_price'])) {
//                        // Thêm hóa đơn
//                        $this->_params['data']['paid_type_id'] = ['data']['type'];
//                        $this->getServiceLocator()->get('Admin\Model\BillTable')->saveItem($this->_params, array('task' => 'add-item'));
//
//                        // Cập nhật lại thông tin thanh toán Đơn hàng
//                        $number = new \ZendX\Functions\Number();
//
//                        $price_paid     = $contract['price_paid'] + $number->formatToNumber($this->_params['data']['paid_price']);
//                        $price_accrued  = $contract['price_accrued'] + $number->formatToNumber($this->_params['data']['accrued_price']);
//                        $price_owed     = $contract['price_total'] - $price_paid + $price_accrued;
//
//                        $arrContract = array();
//                        $arrContract['id'] = $contract['id'];
//                        $arrContract['price_paid'] = $price_paid;
//                        $arrContract['price_accrued'] = $price_accrued;
//                        $arrContract['price_owed'] = $price_owed;
//
//                        $this->getServiceLocator()->get('Admin\Model\ContractTable')->saveItem(array('data' => $arrContract), array('task' => 'update-bill-add'));
//                    }
//
//                    $this->flashMessenger()->addSuccessMessage('Thêm hóa đơn thành công');
//                    echo 'success';
//                    return $this->response;
//                }
//            }
//        } else {
//            return $this->redirect()->toRoute('routeAdmin/default', array('controller' => 'notice', 'action' => 'not-found'));
//        }
//
//        $this->_viewModel['myForm']     = $myForm;
//        $this->_viewModel['caption']    = 'Thêm hóa đơn';
//        $this->_viewModel['contract']   = $contract;
//        $this->_viewModel['contact']    = $contact;
//
//        $viewModel = new ViewModel($this->_viewModel);
//        $viewModel->setTerminal(true);
//
//        return $viewModel;
//    }
//
//    // Sửa hóa đơn
//    public function billEditAction() {
//        $dateFormat = new \ZendX\Functions\Date();
//
//        if(!empty($this->_params['data']['id'])) {
//            $item       = $this->getServiceLocator()->get('Admin\Model\BillTable')->getItem(array('id' => $this->_params['data']['id']));
//            $contract   = $this->getServiceLocator()->get('Admin\Model\ContractTable')->getItem(array('id' => $item['contract_id']));
//            $contact    = $this->getServiceLocator()->get('Admin\Model\ContactTable')->getItem(array('id' => $contract['contact_id']));
//
//            if($contract['lock']){
//                return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'lock', 'type' => 'modal'));
//            }
//        } else {
//            return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'not-found', 'type' => 'modal'));
//        }
//
//        if($this->getRequest()->isPost()){
//            $myForm = new \Admin\Form\Contract\BillEdit($this->getServiceLocator());
//            $myForm->setInputFilter(new \Admin\Filter\Contract\BillEdit(array('data' => $this->_params['data'], 'item' => $item)));
//            if ($item['type'] == 'Thu') {
//                $caption = 'Sửa phiếu thu';
//                $message = 'Sửa phiếu thu thành công';
//            } elseif ($item['type'] == 'Chi') {
//                $caption = 'Sửa phiếu chi';
//                $message = 'Sửa phiếu chi thành công';
//            }
//
//            if($this->_params['data']['modal'] == 'success') {
//                $myForm->setData($this->_params['data']);
//                if($myForm->isValid()){
//                    $this->_params['data']      = $myForm->getData(FormInterface::VALUES_AS_ARRAY);
//                    $this->_params['contract']  = $contract;
//                    $this->_params['contact']   = $contact;
//                    $this->_params['item']      = $item;
//
//                    $result = $this->getServiceLocator()->get('Admin\Model\BillTable')->saveItem($this->_params, array('task' => 'contract-edit-item'));
//
//                    $this->flashMessenger()->addSuccessMessage($message);
//                    echo 'success';
//                    return $this->response;
//                }
//            } else {
//                $item_options = !empty($item['options']) ? unserialize($item['options']) : array();
//                $item = array_merge($item, $item_options);
//                $item['date'] = $dateFormat->formatToView($item['date']);
//
//                $myForm->setData($item);
//            }
//        } else {
//            return $this->redirect()->toRoute('routeAdmin/default', array('controller' => 'notice', 'action' => 'not-found'));
//        }
//
//        $this->_viewModel['myForm']     = $myForm;
//        $this->_viewModel['caption']    = $caption;
//        $this->_viewModel['item']       = $item;
//        $this->_viewModel['contract']   = $contract;
//
//        $viewModel = new ViewModel($this->_viewModel);
//        $viewModel->setTerminal(true);
//
//        return $viewModel;
//    }
//
//    // Xóa hóa đơn
//    public function billDeleteAction() {
//        if(!empty($this->_params['data']['id'])) {
//            $item       = $this->getServiceLocator()->get('Admin\Model\BillTable')->getItem(array('id' => $this->_params['data']['id']));
//            $contract   = $this->getServiceLocator()->get('Admin\Model\ContractTable')->getItem(array('id' => $item['contract_id']));
//            $contact    = $this->getServiceLocator()->get('Admin\Model\ContactTable')->getItem(array('id' => $contract['contact_id']));
//
//            if($contract['lock']){
//                return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'lock', 'type' => 'modal'));
//            }
//        } else {
//            return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'not-found', 'type' => 'modal'));
//        }
//
//        if($this->getRequest()->isPost()){
//            $myForm = new \Admin\Form\Contract\BillDelete($this->getServiceLocator());
//            $myForm->setInputFilter(new \Admin\Filter\Contract\BillDelete($this->_params));
//            $myForm->setData($item);
//
//            if($this->_params['data']['modal'] == 'success') {
//                $myForm->setData($this->_params['data']);
//                if($myForm->isValid()){
//                    $this->_params['data']      = $myForm->getData(FormInterface::VALUES_AS_ARRAY);
//                    $this->_params['contract']  = $contract;
//                    $this->_params['contact']   = $contact;
//                    $this->_params['item']      = $item;
//
//                    $result = $this->getServiceLocator()->get('Admin\Model\BillTable')->deleteItem($this->_params, array('task' => 'contract-delete-item'));
//
//                    $this->flashMessenger()->addSuccessMessage('Xóa hóa đơn thành công');
//                    echo 'success';
//                    return $this->response;
//                }
//            }
//        } else {
//            return $this->redirect()->toRoute('routeAdmin/default', array('controller' => 'notice', 'action' => 'not-found'));
//        }
//
//        $this->_viewModel['myForm']         = $myForm;
//        $this->_viewModel['caption']        = 'Xóa hóa đơn';
//        $this->_viewModel['item']           = $item;
//        $this->_viewModel['contract']       = $contract;
//        $this->_viewModel['bill_type']      = array('paid' => 'Thu', 'accrued' => 'Chi', 'surcharge' => 'Phụ phí');
//        $this->_viewModel['paid_type']      = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array( "table" => "document", "where" => array( "code" => "bill-type-paid" ), "order" => array("ordering" => "ASC", "created" => "ASC", "name" => "ASC"), "view"  => array( "key" => "id", "value" => "name", "sprintf" => "%s" ) ), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
//        $this->_viewModel['accrued_type']   = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array( "table" => "document", "where" => array( "code" => "bill-type-accrued" ), "order" => array("ordering" => "ASC", "created" => "ASC", "name" => "ASC"), "view"  => array( "key" => "id", "value" => "name", "sprintf" => "%s" ) ), array('task' => 'cache'));
//        $this->_viewModel['surcharge_type'] = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array( "table" => "document", "where" => array( "code" => "bill-type-surcharge" ), "order" => array("ordering" => "ASC", "created" => "ASC", "name" => "ASC"), "view"  => array( "key" => "id", "value" => "name", "sprintf" => "%s" ) ), array('task' => 'cache'));
//
//        $viewModel = new ViewModel($this->_viewModel);
//        $viewModel->setTerminal(true);
//
//        return $viewModel;
//    }
//
//    // Chuyển người quản lý
//    public function changeUserAction(){
//
//        if($this->getRequest()->isXmlHttpRequest()) {
//            $contract = $this->getServiceLocator()->get('Admin\Model\ContractTable')->getItem(array('id' => $this->_params['data']['id']), null);
//            $contact = $this->getServiceLocator()->get('Admin\Model\ContactTable')->getItem(array('id' => $contract['contact_id']), null);
//
//            if($contract['lock']){
//                return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'lock', 'type' => 'modal'));
//            }
//
//            if(!empty($contract)) {
//                if($this->getRequest()->isPost()){
//                    $bill = $this->getServiceLocator()->get('Admin\Model\BillTable')->listItem(array('data' => array('contract_id' => $contract['id'])), array('task' => 'list-all'));
//
//                    $this->_params['user'] = $this->getServiceLocator()->get('Admin\Model\UserTable')->getItem(array('id' => $this->_params['data']['user_id']));
//                    $this->_params['contract'] = $contract;
//                    $this->_params['contact'] = $contact;
//                    $this->_params['bill'] = $bill;
//
//                    $result = $this->getServiceLocator()->get('Admin\Model\ContractTable')->saveItem($this->_params, array('task' => 'change-user'));
//                }
//            }
//
//            return $this->response;
//        } else {
//            if($this->getRequest()->isPost()){
//                $myForm = new \Admin\Form\Contract\ChangeUser($this->getServiceLocator(), $this->_params);
//
//                if($this->getRequest()->isPost()){
//                    $items = $this->getServiceLocator()->get('Admin\Model\ContractTable')->listItem(array('ids' => $this->_params['data']['cid']), array('task' => 'list-item-multi'));
//                }
//
//                $this->_viewModel['myForm']	                = $myForm;
//                $this->_viewModel['caption']                = 'Đơn hàng - Chuyển quyền quản lý';
//                $this->_viewModel['items']                  = $items;
//                $this->_viewModel['user']                   = $this->getServiceLocator()->get('Admin\Model\UserTable')->listItem(null, array('task' => 'cache'));
//                $this->_viewModel['sale_group']             = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'lists-group')), array('task' => 'cache'));
//                $this->_viewModel['sale_branch']            = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sale-branch')), array('task' => 'cache'));
//                $this->_viewModel['product']                = $this->getServiceLocator()->get('Admin\Model\ProductTable')->listItem(null, array('task' => 'cache-active'));
//            } else {
//                return $this->redirect()->toRoute('routeAdmin/default', array('controller' => $this->_params['controller'], 'action' => 'index'));
//            }
//        }
//
//        return new ViewModel($this->_viewModel);
//    }
//
//    public function changeDeliveryAction()
//    {
//        $myForm  = new \Admin\Form\Contract\ChangeDelivery($this->getServiceLocator(), $this->_userInfo->getUserInfo());
//        $caption = 'Đơn hàng - Thêm quyền giục đơn';
//
//        if ($this->getRequest()->isPost()) {
//            if (!empty($this->_params['data']['contract_ids'])) {
//                $contract_ids = $this->_params['data']['contract_ids'];
//                $myForm->setInputFilter(new \Admin\Filter\Contract\ChangeDelivery(array('data' => $this->_params['data'])));
//                $myForm->setData($this->_params['data']);
//
//                if ($myForm->isValid()) {
//                    $this->_params['data'] = $myForm->getData(FormInterface::VALUES_AS_ARRAY);
//                    $this->_params['user'] = $this->getServiceLocator()->get('Admin\Model\UserTable')->getItem(array('id' => $this->_params['data']['user_id']));
//
//                    $result = $this->getServiceLocator()->get('Admin\Model\ContractTable')->saveItem($this->_params, array('task' => 'change-delivery'));
//
//                    $this->flashMessenger()->addSuccessMessage('Thêm giục đơn ' . $result . ' 5 đơn hàng thành công');
//                    $this->goRoute();
//                }
//            } else {
//                $contract_ids = @implode(',', $this->_params['data']['cid']);
//            }
//        } else {
//            return $this->redirect()->toRoute('routeAdmin/default', array('controller' => 'notice', 'action' => 'not-found'));
//        }
//
//        $this->_viewModel['contract_ids'] = $contract_ids;
//        $this->_viewModel['myForm']      = $myForm;
//        $this->_viewModel['caption']     = $caption;
//        return new ViewModel($this->_viewModel);
//    }
//
//    public function shareOrderAction()
//    {
//        $myForm  = new \Admin\Form\Contract\ShareOrder($this->getServiceLocator(), $this->_userInfo->getUserInfo());
//        $caption = 'Đơn hàng - Thêm quyền chăm sóc';
//
//        if ($this->getRequest()->isPost()) {
//            if (!empty($this->_params['data']['contract_ids'])) {
//                $dateFormat = new \ZendX\Functions\Date();
//                $contract_ids = $this->_params['data']['contract_ids'];
//                $myForm->setInputFilter(new \Admin\Filter\Contract\ShareOrder(array('data' => $this->_params['data'])));
//                $myForm->setData($this->_params['data']);
//
//                if ($myForm->isValid()) {
//                    $this->_params['data'] = $myForm->getData(FormInterface::VALUES_AS_ARRAY);
//                    $this->_params['user'] = $this->getServiceLocator()->get('Admin\Model\UserTable')->getItem(array('id' => $this->_params['data']['user_id']));
//                    # tạo liên hệ mới
//                    $contract_ids = explode(',', $this->_params['data']['contract_ids']);
//                    foreach($contract_ids as $id){
//                        $contract = $this->getServiceLocator()->get('Admin\Model\ContractTable')->getItem(array('id' => $id));
//                        if(empty($contract['care_id'])){
//                            $contact = $this->getServiceLocator()->get('Admin\Model\ContactTable')->getItem(array('id' => $contract['contact_id']));
//                            if(empty($contact['care_id'])) {
//                                $contact_params['care_id'] = $this->_params['data']['user_id'];
//                                $contact_params['id'] = $contact['id'];
//                                $this->getServiceLocator()->get('Admin\Model\ContactTable')->saveItem($contact_params, array('task' => 'update-care-contact'));
//                            }
//                        }
//                    }
//                    $result = $this->getServiceLocator()->get('Admin\Model\ContractTable')->saveItem($this->_params, array('task' => 'change-care'));
//
//                    $this->flashMessenger()->addSuccessMessage('Thêm quyền chăm sóc ' . $result . ' đơn hàng thành công');
//                    $this->goRoute();
//                }
//            } else {
//                $contract_ids = @implode(',', $this->_params['data']['cid']);
//            }
//        } else {
//            return $this->redirect()->toRoute('routeAdmin/default', array('controller' => 'notice', 'action' => 'not-found'));
//        }
//
//        $this->_viewModel['contract_ids'] = $contract_ids;
//        $this->_viewModel['myForm']      = $myForm;
//        $this->_viewModel['caption']     = $caption;
//        return new ViewModel($this->_viewModel);
//    }
//
//    public function printMultiOrderAction()
//    {
////        $token = '07da21A79A4a2eC902F4DBcD6007f7443b9543B2';
////        $idsArray=['S22620562.MB3-01-A7.1982417997','S22620562.BO.MN6-05-D1.1923217495','S22620562.BO.SGP23-E47.1981878263'];
//        $ids = $this->params()->fromQuery('ids', null);
//        $token = $this->params()->fromQuery('token', null);
//        $idsArray = explode(',', $ids);
//        $mergedPdf = new Fpdi();
//        foreach ($idsArray as $id) {
//            $pdfContent = $this->ghtk_call("/services/label/{$id}?original=portrait&page_size=A6", [], 'GET', $token);
//            if ($pdfContent === false || strpos($pdfContent, '%PDF') !== 0) {
//                continue;
//            }
//
//            $tempFile = tempnam(sys_get_temp_dir(), 'pdf');
//            file_put_contents($tempFile, $pdfContent);
//            $pageCount = $mergedPdf->setSourceFile($tempFile);
//            for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
//                $templateId = $mergedPdf->importPage($pageNo);
//                $size = $mergedPdf->getTemplateSize($templateId);
//
//                $mergedPdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
//                $mergedPdf->useTemplate($templateId);
//            }
//            unlink($tempFile);
//        }
//        header('Content-Type: application/pdf');
//        header('Content-Disposition: inline; filename="merged_don_hang.pdf"');
//        header('Content-Transfer-Encoding: binary');
//        header('Accept-Ranges: bytes');
//
//        $mergedPdf->Output('I', 'merged_don_hang.pdf');
//        exit;
//    }
//

//
//    // cập nhật công nợ khách hàng
//    public function editPricePaidAction() {
//        $myForm = new \Admin\Form\Contract\EditPricePaid($this->getServiceLocator(), $this->_params);
//
//        if(!empty($this->_params['data']['id'])) {
//            $contract = $this->getServiceLocator()->get('Admin\Model\ContractTable')->getItem(array('id' => $this->_params['data']['id']));
//            $myForm->setData($contract);
//            if($contract['lock']){
//                return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'lock', 'type' => 'modal'));
//            }
//        } else {
//            return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'not-found', 'type' => 'modal'));
//        }
//
//        if($this->getRequest()->isPost()){
//            if($this->_params['data']['modal'] == 'success') {
//                $myForm->setInputFilter(new \Admin\Filter\Contract\EditPricePaid($this->_params));
//                $myForm->setData($this->_params['data']);
//
//                if($myForm->isValid()){
//                    $this->_params['data'] = $myForm->getData(FormInterface::VALUES_AS_ARRAY);
//                    $this->_params['item'] = $contract;
//                    $this->getServiceLocator()->get('Admin\Model\ContractTable')->saveItem($this->_params, array('task' => 'update-price'));
//                    $this->flashMessenger()->addSuccessMessage('Cập nhật dữ liệu thành công');
//                    echo 'success';
//                    return $this->response;
//                }
//            } else {
//                $myForm->setData($this->_params['data']);
//            }
//        } else {
//            return $this->redirect()->toRoute('routeAdmin/default', array('controller' => 'notice', 'action' => 'not-found'));
//        }
//
//        $this->_viewModel['myForm']     = $myForm;
//        $this->_viewModel['contract']   = $contract;
//        $this->_viewModel['caption']    = 'Đối soát thủ công';
//
//        $viewModel = new ViewModel($this->_viewModel);
//        $viewModel->setTerminal(true);
//
//        return $viewModel;
//    }
//
//    public function importShipedAction()
//    {
//        $myForm = new \Admin\Form\Contract\Import($this->getServiceLocator(), $this->_params);
//        $myForm->setInputFilter(new \Admin\Filter\Contract\Import($this->_params));
//        $this->_viewModel['caption'] = 'Cập nhật ngày xuất kho cho đơn hàng';
//        $this->_viewModel['myForm']  = $myForm;
//        $viewModel                   = new ViewModel($this->_viewModel);
//
//        if ($this->getRequest()->isXmlHttpRequest()) {
//            if ($this->getRequest()->isPost()) {
//                if(!empty($this->_params['data']['ghtk_code'])){
//                    $contract = $this->getServiceLocator()->get('Admin\Model\ContractTable')->getItem(array('ghtk_code' => $this->_params['data']['ghtk_code']), array('task' => 'ghtk-code'));
//                    if(empty($contract)){
//                        $contract = $this->getServiceLocator()->get('Admin\Model\ContractTable')->getItem(array('code' => $this->_params['data']['code']), array('task' => 'by-code'));
//                    }
//                    if (empty($contract)) {
//                        echo json_encode(array(
//                            'status'=> 1,
//                            'data' => [],
//                            'message' => 'Đơn hàng không tồn tại',
//                        ));
//                    } else {
//                        if(empty($this->_params['data']['shipped_date'])){
//                            echo json_encode(array(
//                                'status'=> 1,
//                                'data' => [],
//                                'message' => 'Nhập ngày xuất kho',
//                            ));
//                            return $this->response;
//                        }
//                        if(empty($this->_params['data']['ghtk_status'])){
//                            echo json_encode(array(
//                                'status'=> 1,
//                                'data' => [],
//                                'message' => 'Nhập mã trạng thái',
//                            ));
//                            return $this->response;
//                        }
//                        else{
//                            $status_code = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->getItem(array('alias' => $this->_params['data']['ghtk_status'], 'code' => 'viettel-status'), array('task' => 'by-custom-alias'));
//                            if(empty($status_code)){
//                                echo json_encode(array(
//                                    'status'=> 1,
//                                    'data' => [],
//                                    'message' => 'Mã trạng thái không tồn tại',
//                                ));
//                                return $this->response;
//                            }
//                        }
//
//                        $data_update = array(
//                            'id' => $contract['id'],
//                            'shipped_date' => $this->_params['data']['shipped_date'],
//                            'ghtk_status' => $this->_params['data']['ghtk_status'],
//                        );
//                        $result = $this->getServiceLocator()->get('Admin\Model\ContractTable')->saveItem(array('item'=> $contract, 'data' => $data_update), array('task' => 'update-item'));
//                        if($result){
//                            $this->updateNumberKiotviet($contract); // trừ số lượng sang kiotviet
//                            echo json_encode(array(
//                                'status'=> 2,
//                                'message' => 'Thành công',
//                            ));
//                        }
//                    }
//                }
//                else{
//                    echo json_encode(array(
//                        'status'=> 1,
//                        'data' => [],
//                        'message' => 'Mã vận đơn không tồn tại',
//                    ));
//                }
//                return $this->response;
//            }
//        }
//        else {
//            if ($this->getRequest()->isPost()) {
//                $myForm->setData($this->_params['data']);
//                if ($myForm->isValid()) {
//                    if (!empty($this->_params['data']['file_import']['tmp_name'])) {
//                        $upload      = new \ZendX\File\Upload();
//                        $file_import = $upload->uploadFile('file_import', PATH_FILES . '/import/', array());
//                    }
//                    $viewModel->setVariable('file_import', $file_import);
//                    $viewModel->setVariable('import', true);
//
//                    require_once PATH_VENDOR . '/Excel/PHPExcel/IOFactory.php';
//                    $objPHPExcel = \PHPExcel_IOFactory::load(PATH_FILES . '/import/' . $file_import);
//
//                    $sheetData = $objPHPExcel->getActiveSheet(1)->toArray(null, true, true, true);
//                    $viewModel->setVariable('sheetData', $sheetData);
//                }
//            }
//        }
//
//        return $viewModel;
//    }
//
//    public function exportAction() {
//        $dateFormat             = new \ZendX\Functions\Date();
//        $items                  = $this->getTable()->listItem(array('ids' => $this->_params['data']['cid']), array('task' => 'list-item-export'));
////        $items                  = $this->getTable()->listItem($this->_params, array('task' => 'list-item', 'paginator' => false));
//
//        $user                   = $this->getServiceLocator()->get('Admin\Model\UserTable')->listItem(null, array('task' => 'cache'));
//        $sale_group             = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'lists-group')), array('task' => 'cache'));
//        $sale_branch            = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sale-branch')), array('task' => 'cache'));
//        $contract_type          = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sale-contract-type')), array('task' => 'cache'));
//        $sale_history_action    = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sale-history-action')), array('task' => 'cache'));
//        $sale_history_result    = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sale-history-result')), array('task' => 'cache'));
//        $transport              = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'transport')), array('task' => 'cache'));
//        $location_city          = $this->getServiceLocator()->get('Admin\Model\LocationsTable')->listItem(array('level' => 1), array('task' => 'cache'));
//        $location_district      = $this->getServiceLocator()->get('Admin\Model\LocationsTable')->listItem(array('level' => 2), array('task' => 'cache'));
//
//        $status_product         = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'production-department')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
//        $status_check           = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'status-check')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
//        $status_accounting      = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'status-acounting')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
//        $shipper                = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'shipper')), array('task' => 'cache')), array('key' => 'id', 'value' => 'object'));
//        $products               = $this->getServiceLocator()->get('Admin\Model\ProductTable')->listItem(null, array('task' => 'cache-active'));
//
//        $carpet_color = $this->getServiceLocator()->get('Admin\Model\CarpetColorTable')->listItem(null, array('task' => 'cache'));
//        $tangled_color          = $this->getServiceLocator()->get('Admin\Model\TangledColorTable')->listItem(null, array('task' => 'cache'));
//        $flooring               = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'flooring')), array('task' => 'cache'));
//        //Include PHPExcel
//        require_once PATH_VENDOR . '/Excel/PHPExcel.php';
//
//        // Config
//        $config = array(
//            'sheetData' => 0,
//            'headRow' => 1,
//            'startRow' => 2,
//            'startColumn' => 0,
//        );
//
//        // Column
//        $arrColumn = array('A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z','AA','AB','AC','AD','AE','AF','AG','AH','AI','AJ','AK','AL','AM','AN','AO','AP','AQ','AR','AS','AT','AU','AV','AW','AX','AY','AZ','BA','BB','BC','BD','BE','BF','BG','BH','BI','BJ','BK','BL','BM','BN','BO','BP','BQ','BR','BS','BT','BU','BV','BW','BX','BY','BZ');
//
//        // Data Export
//        $arrData = array(
//            array('field' => 'stt', 'title' => 'STT'),
//            array('field' => 'bill_code', 'title' => 'MÃ VẬN ĐƠN'),
//            array('field' => 'date','type'=>'date', 'title' => 'NGÀY','format'=>'d/m/Y H:i:s'),
//            array('field' => 'code', 'title' => 'MÃ ĐƠN HÀNG'),
//            array('field' => 'user_id', 'title' => 'Nhân viên', 'type' => 'data_source', 'data_source' => $user),
//            array(
//                'field' =>'product',
//                'title' => 'SỐ LƯỢNG + NỘI DUNG',
//                'type' => 'custom_serialize',
//                'data_custom_field' => 'options',
//            ),
//            array('field' => 'sale_note', 'title' => 'GHI CHÚ SALES', 'type' => 'options', 'option_field' => 'sale_note'),
//            array('field' => 'shipper_id', 'title' => 'NV GIAO HÀNG', 'type' => 'data_source', 'data_source' => $shipper),
//            array('field' => 'name', 'title' => 'TÊN NGƯỜI NHẬN'),
//            array('field' => 'weight', 'title' => 'CÂN NẶNG'),
//            array('field' => 'address', 'title' => 'ĐỊA CHỈ'),
//            array('field' => 'phone', 'title' => 'SỐ ĐIỆN THOẠI'),
//            array('field' => 'price_total', 'title' => 'TỔNG TIỀN'),
//            array('field' => 'price_listed','type'=>'listed-price', 'title' => 'GIÁ NIÊM YẾT'),
//            array('field' => 'transport_id', 'title' => 'DỊCH VỤ VẬN CHUYỂN', 'type' => 'data_source', 'data_source' => $transport),
//            array('field' => 'note_order', 'title' => 'GHI CHÚ ĐỐI VỚI CÁC ĐƠN HÀNG ĐẦU NHẬN TT'),
//            array('field' => 'view_product', 'title' => 'CHO KHÁCH XEM HÀNG'),
//        );
//
//        // Create new PHPExcel object
//        $objPHPExcel = new \PHPExcel();
//
//        // Set document properties
//        $objPHPExcel->getProperties()->setCreator($this->_userInfo->getUserInfo('name'))
//        							 ->setLastModifiedBy($this->_userInfo->getUserInfo('username'))
//        							 ->setTitle("Don_kinh_doanh_".date('d-m-Y'));
//
//        // Dữ liệu tiêu đề cột
//        $startColumn = $config['startColumn'];
//        foreach ($arrData AS $key => $data) {
//            $objPHPExcel->setActiveSheetIndex($config['sheetData'])->setCellValue($arrColumn[$startColumn] . $config['headRow'], $data['title']);
//            $objPHPExcel->getActiveSheet()->getStyle($arrColumn[$startColumn] . $config['headRow'])->getFont()->setBold(true);
//            $objPHPExcel->getActiveSheet()->getColumnDimension($arrColumn[$startColumn])->setAutoSize(true);
//            $startColumn++;
//        }
//
//        // Dữ liệu data
//        $startRow = $config['startRow'];
//        $i = 1;
//
//        foreach ($items AS $item) {
//            $item['stt'] = $i;
//            $options = unserialize($item['options']);
//            $contact_options = unserialize($item['contact_options']);
//
//            $item['name'] = !empty($options['contract_received']['name']) ? $options['contract_received']['name'] : $item['contact_name'];
//            $item['address'] = !empty($options['contract_received']['address']) ? $options['contract_received']['address'] : $contact_options['address'];
//            $item['phone'] = !empty($options['contract_received']['phone']) ? $options['contract_received']['phone'] : $item['contact_phone'];
//            $item['product_name'] = $options['product_name'];
//            $startColumn = $config['startColumn'];
//            foreach ($arrData AS $key => $data) {
//                switch ($data['type']) {
//                    case 'date':
//                        $formatDate = $data['format'] ? $data['format'] : 'd/m/Y';
//                        $value = '\''.date($formatDate,strtotime($item[$data['field']]));// $dateFormat->formatToView($item[$data['field']], $formatDate);
//                        break;
//                    case 'data_source':
//                        $field = $data['data_source_field'] ? $data['data_source_field'] : 'name';
//                        $value = $data['data_source'][$item[$data['field']]][$field];
//                        break;
//                    case 'listed-price':
//                        $value = array_sum(array_column($options['product'],'listed_price'));
//                        break;
//                   	case 'data_serialize':
//                        $data_serialize = $item[$data['data_serialize_field']] ? unserialize($item[$data['data_serialize_field']]) : array();
//                        $value = $data_serialize[$data['field']];
//
//                        if(!empty($data['data_source'])) {
//                            $field = $data['data_source_field'] ? $data['data_source_field'] : 'name';
//                            $value = $data['data_source'][$data_serialize[$data['field']]][$field];
//                        }
//                        if(!empty($data['data_date_format'])) {
//                            $value = $dateFormat->formatToView($data_serialize[$data['field']], $data['data_date_format']);
//                        }
//                        break;
//                    case 'options':
//                        $value = $options[$data['option_field']];
//                        break;
//                    case 'custom_serialize':
//                        $value = '';
//                        $data_custom = $item[$data['data_custom_field']] ? unserialize($item[$data['data_custom_field']]) : array();
//                        $key = 0;
//                        foreach ($data_custom[$data['field']] AS $key_f => $value_f) {
//                            $infos = [$carpet_color[$value_f['carpet_color']]['name']?:'Không Làm',$tangled_color[$value_f['tangled_color']]['name']?:'Không Làm',$flooring[$value_f['flooring_id']]['name']?:'Không Làm'];
//                            $value .= (++$key).'. '.$products[$value_f['product_id']]->name.' x '.($value_f['numbers']?:1).' '.$value_f['product_name']. ', '.PHP_EOL.implode(', ',$infos) .PHP_EOL;
//                        }
//                        break;
//                    default:
//                        $value = $item[$data['field']];
//                }
//                $objPHPExcel->setActiveSheetIndex($config['sheetData'])->setCellValue($arrColumn[$startColumn] . $startRow, $value);
//                $objPHPExcel->setActiveSheetIndex($config['sheetData'])->getStyle($arrColumn[$startColumn] . $startRow)->getAlignment()->setWrapText(true);
//                $startColumn++;
//            }
//            $startRow++;
//            $i++;
//        }
//
//        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
//        header('Content-Disposition: attachment;filename="'.'Don_kinh_doanh_'.date('d-m-Y').'.xlsx"');
//        header('Cache-Control: max-age=0');
//        header('Cache-Control: max-age=1');
//        header ('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
//        header ('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT');
//        header ('Cache-Control: cache, must-revalidate');
//        header ('Pragma: public');
//
//        $objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
//        $objWriter->save('php://output');
//        exit;
//
//        return $this->response;
//    }
//

//
//    // Cập nhật tổng số lượng sản phẩm của đơn hàng.
//    public function updateTotalNumberProductAction() {
//        $contracts = $this->getTable()->listItem(null, array('task' => 'list-all'));
//        foreach ($contracts as $keys => $contract){
//            $this->getTable()->saveItem(array('data' => $contract['id']) , array('task' => 'update-number-product-total'));
//        }
//        return $this->response;
//    }
//
//    public function hiddenAction() {
//        $result = $this->getTable()->saveItem($this->_params, array('task' => 'hidden'));
//        $this->flashMessenger()->addSuccessMessage('Ẩn '.$result.' đơn hàng thành công');
//        $this->goRoute(['action' => 'warehouse']);
//    }
//
//    public function showAction() {
//        $result = $this->getTable()->saveItem($this->_params, array('task' => 'show'));
//        $this->flashMessenger()->addSuccessMessage('Hiển thị '.$result.' đơn hàng thành công');
//        $this->goRoute(['action' => 'warehouse-hidden']);
//    }
//
//    // Sửa trạng thái thủ công - chỉ dành cho admin
//    public function editStatusAccountAction() {
//        $myForm = new \Admin\Form\ContractOwed\EditStatus($this->getServiceLocator(), $this->_params);
//
//        if(!empty($this->_params['data']['id'])) {
//            $contract = $this->getServiceLocator()->get('Admin\Model\ContractTable')->getItem(array('id' => $this->_params['data']['id']));
//            $myForm->setData($contract);
//
//            if($contract['lock']){
//                return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'lock', 'type' => 'modal'));
//            }
//        } else {
//            return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'not-found', 'type' => 'modal'));
//        }
//
////        if($this->getRequest()->isPost()){
////            if($this->_params['data']['modal'] == 'success') {
////                $myForm->setData($this->_params['data']);
////
////                if($myForm->isValid()){
////                    $this->_params['data'] = $myForm->getData(FormInterface::VALUES_AS_ARRAY);
////                    $result = $this->getTable()->updateItem($this->_params, array('task' => 'update-status'));
////
////                    $this->flashMessenger()->addSuccessMessage('Cập nhật dữ liệu thành công');
////                    echo 'success';
////                    return $this->response;
////                }
////            }
////        } else {
////            return $this->redirect()->toRoute('routeAdmin/default', array('controller' => 'notice', 'action' => 'not-found'));
////        }
//
//        $this->_viewModel['myForm']     = $myForm;
//        $this->_viewModel['contract']   = $contract;
//        $this->_viewModel['caption']    = 'Sửa trạng thái';
//
//        $viewModel = new ViewModel($this->_viewModel);
//        $viewModel->setTerminal(true);
//
//        return $viewModel;
//    }
//
//    // Đẩy đơn hàng sang giao hàng tiết kiệm
//    public function sendGhtkAction() {
//        $id_viettel_key = $this->params('id');
//        if(!empty($id_viettel_key)){
//            $ditem = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->getItem(array('id' => $id_viettel_key));
//            $ghtk_key = $ditem->alias;
//            if(!empty($ghtk_key)){
//                $myForm   = new \Admin\Form\Contract\SendGhtk($this, array('token' => $ghtk_key));
//
//                $this->_viewModel['myForm']         = $myForm;
//                $this->_viewModel['caption']        = 'Đẩy đơn hàng sang GHTK bằng tài khoản: '.$ditem->name;
//
//                if($this->getRequest()->isPost()){
//                    if($this->_params['data']['modal'] == 'success') {
//                        $myForm->setInputFilter(new \Admin\Filter\Contract\SendGhtk(array('data' => $this->_params['data'],)));
//                        $myForm->setData($this->_params['data']);
//                        if($myForm->isValid()) {
//                            $locations = $this->getServiceLocator()->get('Admin\Model\LocationsTable')->listItem(null, array('task' => 'cache'));
//                            $contracts_type	= \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array( "where" => array( "code" => "production-type" )), array('task' => 'cache')), array('key' => 'id', 'value' => 'alias'));
//
//                            $ids = json_decode($this->_params['data']['list_data_id'], true);
//                            $pick_address_id = $this->_params['data']['pick_address_id'];
////                            $is_freeship = $this->_params['data']['is_freeship'];
//                            $tags = $this->_params['data']['tags'];
//
//                            $shops = json_decode($this->ghtk_call("/services/shipment/list_pick_add", [], 'GET', $ghtk_key), true)['data'];
//                            foreach($shops as $shop){
//                                if($pick_address_id == $shop['pick_address_id']){
//                                    $address = explode(',', $shop['address']);
//                                    $pick_item['pick_address_id']  =$pick_address_id;
//                                    $pick_item['pick_name']        = $shop['pick_name'];
//                                    $pick_item['pick_tel']         = $shop['pick_tel'];
//                                    $pick_item['pick_province']    = $address[sizeof($address)-1];
//                                    $pick_item['pick_district']    = $address[sizeof($address)-2];
//                                    $pick_item['pick_ward']        = $address[sizeof($address)-3];
//                                    $pick_item['pick_address']     = $address[sizeof($address)-4];
//                                    break;
//                                }
//                            }
//
//                            $listData_ghtk = [];
//                            foreach($ids as $id){
//                                $contract = $this->getServiceLocator()->get('Admin\Model\ContractTable')->getItem(array('id' => $id['id']));
//                                if(($contract['status_id'] == DA_CHOT || $contract['status_id'] == DANG_DONG_GOI) && $contract['delete'] == 0 && $contracts_type[$contract['production_type_id']] == DON_TINH){
//                                    $contract['options'] = unserialize($contract['options'])['product'];
//                                    $order_item = [];
//
////                                    if(!empty($pick_address_id)){
//                                    $order_item['pick_address_id']  = $pick_item['pick_address_id'];
//                                    $order_item['pick_name']        = $pick_item['pick_name'];
//                                    $order_item['pick_province']    = $pick_item['pick_province'];
//                                    $order_item['pick_district']    = $pick_item['pick_district'];
//                                    $order_item['pick_ward']        = $pick_item['pick_ward'];
//                                    $order_item['pick_address']     = $pick_item['pick_address'];
//                                    $order_item['pick_tel']         = $pick_item['pick_tel'];
////                                    }
////                                    else{
////                                        $warehouse = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->getItem(array('id' => $contract['groupaddressId']));
////                                        if(!empty($warehouse)){
////                                            $address = explode(',', $warehouse['address']);
////                                            $order_item['pick_name']        = $warehouse['name'];
////                                            $order_item['pick_province']    = $address[sizeof($address)-1];
////                                            $order_item['pick_district']    = $address[sizeof($address)-2];
////                                            $order_item['pick_ward']        = $address[sizeof($address)-3];
////                                            $order_item['pick_address']     = $address[sizeof($address)-4];
////                                            $order_item['pick_tel']         = $warehouse['phone'];
////                                        }
////                                    }
//
//                                    $products = [];
//                                    $total_weight = $total_cost = 0;
//                                    $bbs_type = ''; // b1: có sp trong đơn hàng có khối lượng >= 20, b2 k có sp >= 20kg nhưng tổng lớn hơn 20kg
//                                    $list_name = '';
//                                    foreach($contract['options'] as $key => $value){
//                                        if($value['weight'] >=  20){
//                                            $bbs_type = 'b1';
//                                        }
//                                        $total_weight += $value['weight'];
//                                        $pname = $value['full_name'].' - sl('.$value['numbers'].') - '.$value['car_year'];
//                                        $list_name .= $pname.', ';
//                                        $total_cost += $value['numbers'] * $value['cost_new'];
//                                    }
//                                    if($total_weight > 30){
//                                        $total_weight = 30;
//                                    }
//                                    foreach($contract['options'] as $key => $value){
//                                        if($total_weight >= 20) {
//                                            if($bbs_type == 'b1'){
//                                                if ($value['weight'] >= 20) {
//                                                    $pro['name'] = $pname;
//                                                    $pro['weight'] = $value['weight'] > 30 ? 30 : $value['weight'];
////                                                    $pro['quantity'] = $value['numbers'];
//                                                    $pro['quantity'] = 1;
//                                                    $pro['product_code'] = $value['code'];
//                                                    $pro['length'] = $value['length'];
//                                                    $pro['width'] = $value['width'];
//                                                    $pro['height'] = $value['height'];
//
//                                                    $products[] = $pro;
//                                                    break;
//                                                }
//                                            }
//                                            else{
//                                                $pro['name'] = $pname;
//                                                $pro['weight'] = $total_weight;
////                                                $pro['quantity'] = $value['numbers'];
//                                                $pro['quantity'] = 1;
//                                                $pro['product_code'] = $value['code'];
//                                                $pro['length'] = $value['length'];
//                                                $pro['width'] = $value['width'];
//                                                $pro['height'] = $value['height'];
//
//                                                $products[] = $pro;
//                                                break;
//                                            }
//                                        }
//                                        else{
//                                            $pro['name'] = $pname;
//                                            $pro['weight'] = $total_weight;
////                                            $pro['quantity'] = $value['numbers'];
//                                            $pro['quantity'] = 1;
//                                            $pro['product_code'] = $value['code'];
//                                            $pro['length'] = $value['length'];
//                                            $pro['width'] = $value['width'];
//                                            $pro['height'] = $value['height'];
//
//                                            $products[] = $pro;
//                                            break;
//                                        }
//                                    }
//                                    $products[0]['name'] = $list_name;
//                                    $listData_ghtk[$contract['id']]['products'] = $products;
//
//                                    $order_item['id'] = $contract['code'];
//
//                                    // Thông tin khách hàng ships giao hàng
//                                    $order_item['tel']       = $contract['phone'];
//                                    $order_item['name']      = $contract['name'];
//                                    $order_item['province']  = $locations[$contract['location_city_id']]->name;
//                                    $order_item['district']  = $locations[$contract['location_district_id']]->fullname;
//                                    $order_item['ward']      = $locations[$contract['location_town_id']]->fullname;
//                                    $order_item['street']    = $contract['address'];
//                                    $order_item['address']   = $contract['address'];
//                                    $order_item['hamlet']    = "Khác";
//
//                                    $order_item['is_freeship'] = $contract['fee_type'] == 'seller' ? 1 : 0; // 1 người bán trả phí, 0 người mua trả phí
//                                    $order_item['tags'] = $tags;
//                                    $order_item['pick_money'] = $contract['price_owed']; // Tiền hàng ship phải thu
//                                    $order_item['note'] = $contract['ghtk_note'];
//                                    $order_item['value'] = $contract['price_total'] > 0 ? $contract['price_total'] : $total_cost * 2; // giá trị đóng bảo hiểm
//                                    $order_item['transport'] = "road"; // road đường bộ, fly đường bay
//                                    $order_item['deliver_work_shift'] = $contract['deliver_work_shift']; // Thời gian giao hàng
//                                    if($total_weight >= 20){
//                                        $order_item['3pl'] = 1; // Hàng theo kích thước khối lượng lớn BBS
//                                    }
//
//                                    $listData_ghtk[$contract['id']]['order'] = $order_item;
//                                }
//                            }
//
//                            foreach ($listData_ghtk as $key => $value){
//                                $result = $this->ghtk_call('/services/shipment/order/?ver=1.5', $value, 'POST', $ghtk_key);
//                                $res = json_decode($result, true);
//
//                                if($res['success']){
//                                    $contract_code_success[] = $value['order']['id'];
//                                    $order_code_ghtk[] = $res['order']['label'];
//
//                                    $arrParam['id']             = $key;
//                                    $arrParam['ghtk_code']      = $res['order']['label'];
//                                    $arrParam['ghtk_result']    = $res['order'];
//                                    $arrParam['ghtk_status']    = $res['order']['status_id'];
//                                    $arrParam['price_transport']= $res['order']['fee'];
//                                    $arrParam['unit_transport'] = 'ghtk';
//                                    $arrParam['token']          = $ghtk_key;
//                                    $this->getServiceLocator()->get('Admin\Model\ContractTable')->updateItem(array('data' => $arrParam),  array('task' => 'update-ghtk'));
//                                }
//                                else{
//                                    $contract_code_error[] = 'Đơn số : '. $value['order']['id'] .' gặp lỗi do '.$res['message'];
//                                }
//                            }
//
//                            if(!empty($contract_code_success)){
//                                $this->flashMessenger()->addSuccessMessage('Các đơn đã đẩy thành công sang GHTK '.implode(', ', $contract_code_success) );
//                            }
//                            if(!empty($contract_code_error)){
//                                $this->flashMessenger()->addSuccessMessage(', Chưa đẩy thành công '.implode(', ', $contract_code_error) );
//                            }
//
////                            $order_code_ghtk='S22620562.MB3-01-A7.1982417997,S22620562.BO.MN6-05-D1.1923217495,S22620562.BO.SGP23-E47.1981878263';
////                            $ghtk_key = '07da21A79A4a2eC902F4DBcD6007f7443b9543B2';
//                            $order_code_ghtk = implode(',', $order_code_ghtk);
//                            $this->getResponse()->getHeaders()->addHeaderLine('Content-Type', 'application/json');
//                            $res_data = array(
//                                'type' => 'print_contract_order_ghtk',
//                                'token' => $ghtk_key,
//                                'ids' => $order_code_ghtk,
//                            );
//                            echo json_encode($res_data);
//                            return $this->response;
//                        }
//                    }
//                }
//            }
//        }
//        $viewModel =  new ViewModel($this->_viewModel);
//        $viewModel->setTerminal(true);
//
//        return $viewModel;
//    }
//
//    public function transportCancelAction() {
//        if($this->getRequest()->isPost()) {
//            if(!empty($this->_params['data']['cid'])) {
//                $cid = $this->_params['data']['cid'];
//                $cid_update = array();
//                foreach ($cid as $id){
//                    $contract = $this->getTable()->getItem(array('id' => $id));
//                    if(!empty($contract['ghtk_code'])){
//                        $result = json_decode($this->ghtk_call("/services/shipment/cancel/{$contract['ghtk_code']}", [], 'POST', $contract['token']), true);
//                        if($result['success']){
//                            $cid_update[] = $contract['id'];
//                        }
//                    }
//                }
//                $message = 'Đã Hủy giao '. count($cid_update) .' đơn hàng';
//                $this->flashMessenger()->addSuccessMessage($message);
//            }
//        }
//
//        $this->goRoute(array('action' => 'index'));
//    }
//
    // Đẩy đơn hàng sang viettel post

//
//    // Đẩy đơn hàng sang giao hàng nhanh
//    public function sendGhnAction() {
//        $id_ghn_key = $this->params('id');
//        if(!empty($id_ghn_key)){
//            $ditem = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->getItem(array('id' => $id_ghn_key));
//            $ghn_token = $ditem->alias;
//            if(!empty($ghn_token)){
//                $myForm   = new \Admin\Form\Contract\SendGhn($this, array('token' => $ghn_token));
//
//                $this->_viewModel['myForm']         = $myForm;
//                $this->_viewModel['caption']        = 'Đẩy đơn hàng sang GIAO HÀNG NHANH bằng tài khoản: '.$ditem->name;
//
//                if($this->getRequest()->isPost()){
//                    if($this->_params['data']['modal'] == 'success') {
//                        $myForm->setInputFilter(new \Admin\Filter\Contract\SendGhn(array('data' => $this->_params['data'],)));
//                        $myForm->setData($this->_params['data']);
//                        if($myForm->isValid()) {
//                            $locations = $this->getServiceLocator()->get('Admin\Model\LocationsTable')->listItem(null, array('task' => 'cache'));
//                            $contracts_type	= \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array( "where" => array( "code" => "production-type" )), array('task' => 'cache')), array('key' => 'id', 'value' => 'alias'));
//
//                            $ids = json_decode($this->_params['data']['list_data_id'], true);
//
//                            $pick_shift = $this->_params['data']['pick_shift'];
//                            $required_note = $this->_params['data']['required_note'];
//                            $shopid = $this->_params['data']['shopid'];
//
//                            $listData_ghtk = [];
//                            foreach($ids as $id){
//                                $contract = $this->getServiceLocator()->get('Admin\Model\ContractTable')->getItem(array('id' => $id['id']));
//                                if(($contract['status_id'] == DA_CHOT || $contract['status_id'] == DANG_DONG_GOI) && empty($contract['ghtk_code']) && $contract['delete'] == 0 && $contracts_type[$contract['production_type_id']] == DON_TINH){
//                                    $contract['options'] = unserialize($contract['options'])['product'];
//                                    $warehouse = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->getItem(array('id' => $contract['groupaddressId']));
//                                    if(!empty($warehouse)){
//                                        $address = explode(',', $warehouse['address']);
//
//                                        $order_item["return_phone"] = $warehouse['phone']; // Số điện thoại trả hàng
//                                        $order_item["return_address"] = $warehouse['address']; // Địa chỉ trả hàng
//                                        $order_item["from_name"] = $warehouse['name']; // Người gửi
//                                        $order_item["from_phone"] = $warehouse['phone']; // ĐT gửi
//                                        $order_item["from_address"] = $warehouse['address']; // Địa chỉ gửi
//                                        $order_item["from_ward_name"] = $address[sizeof($address)-3]; // Phường xã gửi
//                                        $order_item["from_district_name"] = $address[sizeof($address)-2]; // Quận/Huyện gửi
//                                        $order_item["from_province_name"] = $address[sizeof($address)-1]; // Tỉnh/Thành gửi
//                                    }
//
//
//                                    $products = [];
//                                    $total_weight = 0;
//                                    $bbs_type = ''; // b1: có sp trong đơn hàng có khối lượng >= 20, b2 k có sp >= 20kg nhưng tổng lớn hơn 20kg
//                                    $list_name = '';
//                                    foreach($contract['options'] as $key => $value){
//                                        if($value['weight'] >=  20){
//                                            $bbs_type = 'b1';
//                                        }
//                                        $total_weight += $value['weight'] * 1000;
//                                        $pname = $value['full_name'].' - sl('.$value['numbers'].') - '.$value['car_year'];
//                                        $list_name .= $pname.', ';
//                                    }
//                                    $service_type_id = 2;
//                                    foreach($contract['options'] as $key => $value){
//                                        if($total_weight >= 20000) {
//                                            $service_type_id = 5;
//                                            if($bbs_type == 'b1'){
//                                                if ($value['weight'] >= 20) {
//                                                    $pro['name']        = $value['full_name'].' - '.$value['car_year'];;
//                                                    $pro['code']        = $value['code'];
//                                                    $pro['quantity']    = $value['numbers'];
//
//                                                    $products[] = $pro;
//                                                }
//                                            }
//                                            else{
//                                                $pro['name']        = $value['full_name'].' - '.$value['car_year'];;
//                                                $pro['code']        = $value['code'];
//                                                $pro['quantity']    = $value['numbers'];
//
//                                                $products[] = $pro;
//                                                break;
//                                            }
//                                        }
//                                        else{
//                                            $pro['name']        = $value['full_name'].' - '.$value['car_year'];;
//                                            $pro['code']        = $value['code'];
//                                            $pro['quantity']    = $value['numbers'];
//
//                                            $products[] = $pro;
//                                            break;
//                                        }
//                                    }
//
//
//
//
////                                    $products = [];
////                                    $total_weight = 0;
////                                    $list_name = '';
////                                    foreach($contract['options'] as $key => $value){
////                                        $total_weight += $value['weight'];
////                                        $pname = $value['full_name'].' - sl('.$value['numbers'].') - '.$value['car_year'];
////                                        $list_name .= $pname.', ';
////
////                                        $pro['name']        = $value['full_name'].' - '.$value['car_year'];;
////                                        $pro['code']        = $value['code'];
////                                        $pro['quantity']    = $value['numbers'];
////                                        $pro['weight']      = $value['weight'] * 1000;
////                                        $pro['length']      = $value['length'];
////                                        $pro['width']       = $value['width'];
////                                        $pro['height']      = $value['height'];
////
////                                        $products[] = $pro;
////                                    }
//
//                                    $order_item["payment_type_id"] = $contract['fee_type'] == 'seller' ? 1 : 2;;// 1 người bán trả phí, 2 người mua trả phí
//                                    $order_item["note"] = $contract['ghtk_note']; // Người gửi ghi chú cho tài xế
//                                    $order_item["required_note"] = $required_note; // Ghi chú cho khách hàng
//                                    $order_item["client_order_code"] = $contract['code']; // Mã đơn hàng crm
//                                    $order_item["to_name"] = $contract['name']; // Người nhận
//                                    $order_item["to_phone"] = $contract['phone']; // Điện thoại nhận
//                                    $order_item["to_address"] = $locations[$contract['location_city_id']]->name; // Địa chỉ nhận
//                                    $order_item["to_ward_name"] = $locations[$contract['location_town_id']]->fullname; // Phường/xã nhận
//                                    $order_item["to_district_name"] = $locations[$contract['location_district_id']]->fullname; // Quận/huyện nhận
//                                    $order_item["to_province_name"] = $locations[$contract['location_city_id']]->name; // Tỉnh/Thành nhận
//                                    $order_item["cod_amount"] = $contract['price_total'] - $contract['price_deposits'];; // giá trị tiền thu hộ Tối đa 10.000.000
//                                    $order_item["content"] = $list_name;
//                                    $order_item["weight"] = $total_weight > 30000 ? 30000 : $total_weight;
//                                    $order_item["length"] = 0;
//                                    $order_item["width"] = 0;
//                                    $order_item["height"] = 0;
//                                    $order_item["insurance_value"] = (int)$contract['price_total'] <= 5000000 ? (int)$contract['price_total'] : 5000000;// Giá trị bảo hiểm đơn hàng tối đa 5tr
//                                    $order_item["service_type_id"] = $service_type_id; // Dịch vụ
//                                    if(!empty($pick_shift)){
//                                        $order_item["pick_shift"] = [(int)$pick_shift]; // Ca lấy hàng
//                                    }
//                                    $order_item["items"] = $products; // Danh sách sản phẩm
//
//                                    $listData_ghtk[$contract['id']] = $order_item;
//                                }
//                            }
//
//                            foreach ($listData_ghtk as $key => $value){
//                                $result = $this->ghn_call('/shipping-order/create', $value, 'POST', $ghn_token, $shopid);
//                                $res = json_decode($result, true);
//                                if($res['code'] == 200){
//                                    $contract_code_success[] = $value['client_order_code'];
//                                    $order_code_ghn[] = $res['data']['order_code'];
//
//                                    $arrParam['id']             = $key;
//                                    $arrParam['ghtk_code']      = $res['data']['order_code'];
//                                    $arrParam['ghtk_result']    = $res['data'];
//                                    $arrParam['ghtk_status']    = 'ready_to_pick'; // Trạng thái - Mới tạo đơn hàng
//                                    $arrParam['price_transport']= $res['data']['total_fee'];
//                                    $arrParam['unit_transport'] = 'ghn';
//                                    $arrParam['token']          = $ghn_token;
//                                    $this->getServiceLocator()->get('Admin\Model\ContractTable')->updateItem(array('data' => $arrParam),  array('task' => 'update-ghtk'));
//                                }
//                                else{
//                                    $contract_code_error[] = 'Đơn số : '. $value['client_order_code'] .' gặp lỗi do '.$res['message'];
//                                }
//                            }
//
//                            if(!empty($contract_code_success)){
//                                $this->flashMessenger()->addSuccessMessage('Các đơn đã đẩy thành công sang GIAO HÀNG NHANH '.implode(', ', $contract_code_success) );
//                            }
//                            if(!empty($contract_code_error)){
//                                $this->flashMessenger()->addSuccessMessage('Chưa đẩy thành công '.implode(', ', $contract_code_error) );
//                            }
//
//                            $this->getResponse()->getHeaders()->addHeaderLine('Content-Type', 'application/json');
//                            // lấy link in đơn hàng
//                            $res_data = array(
//                                'type' => 'success',
//                            );
//                            if(!empty($order_code_ghn)){
//                                $print = $this->ghn_call('/a5/gen-token', array("order_codes" => $order_code_ghn), 'POST', $ghn_token, $shopid);
//                                $print = json_decode($print, true);
//                                $res_data = array(
//                                    'type' => 'print_contract_order_ghn',
//                                    'link_in' => URL_GHN_PRINT."?token=".$print['data']['token'],
//                                );
//                            }
//
//                            echo json_encode($res_data);
//                            return $this->response;
//                        }
//                    }
//                }
//            }
//        }
//        $viewModel =  new ViewModel($this->_viewModel);
//        $viewModel->setTerminal(true);
//
//        return $viewModel;
//    }
//
//    // Cập nhật trạng thái sale đồng loạt
//    public function updateSaleStatusAction() {
//        $myForm   = new \Admin\Form\Contract\UpdateSaleStatus($this->getServiceLocator(), $this->_params);
//
//        $this->_viewModel['myForm']         = $myForm;
//        $this->_viewModel['caption']        = 'Cập nhật trạng thái Sale';
//
//        if($this->getRequest()->isPost()){
//            if($this->_params['data']['modal'] == 'success') {
//                $myForm->setInputFilter(new \Admin\Filter\Contract\UpdateSaleStatus(array('data' => $this->_params['data'],)));
//                $myForm->setData($this->_params['data']);
//                if($myForm->isValid()) {
//                    $list_data_id   = json_decode($this->_params['data']['list_data_id'], true);
//                    $status_id = $this->_params['data']['status_id'];
//                    foreach($list_data_id as $key => $value){
//                        $contract = $this->getServiceLocator()->get('Admin\Model\ContractTable')->getItem(array('id' => $value));
//                        $arrParam['id']             = $value;
//                        $arrParam['status_id']      = $status_id;
//                        $res = $this->getServiceLocator()->get('Admin\Model\ContractTable')->updateItem(array('data' => $arrParam),  array('task' => 'update-status'));
//                        if($res) {
//                            $contract_code_success[] = $contract['code'];
//                        }
//                        else{
//                            $contract_code_error[] = $contract['code'];
//                        }
//                    }
//
//
//                    if(!empty($contract_code_success)){
//                        $this->flashMessenger()->addSuccessMessage('Các đơn đã cập nhật trạng thái thành công '.implode(', ', $contract_code_success) );
//                    }
//                    if(!empty($contract_code_error)){
//                        $this->flashMessenger()->addSuccessMessage('Chưa đẩy thành công '.implode(', ', $contract_code_error) );
//                    }
//
//                    echo 'success';
//                    return $this->response;
//                }
//            }
//        }
//        $viewModel =  new ViewModel($this->_viewModel);
//        $viewModel->setTerminal(true);
//
//        return $viewModel;
//    }
//
//    // Trừ số lượng sản phẩm bên kiotviet thủ công khi đơn lỗi không thể đồng bộ
//    public function updateNumberProductKovAction() {
//        $ids = $this->_params['data']['cid'];
//        foreach($ids as $id){
//            $contract = $this->getServiceLocator()->get('Admin\Model\ContractTable')->getItem(array('id' => $id));
//            if(in_array($contract['ghtk_status'], $this->_ghtk_status) && $contract['shipped'] == 0){
//                $result = $this->kiotviet_call(RETAILER, $this->kiotviet_token, '/orders/' . $contract['id_kov']);
//                $result = json_decode($result, true);
//                if(isset($result['id'])){
//                    $invoiceDetails = $result['orderDetails'];
//                    foreach($invoiceDetails as $key => $value){
//                        unset($invoiceDetails[$key]['viewDiscount']);
//                    }
//                    $invoiceOrderSurcharges = $result['invoiceOrderSurcharges'];
//                    foreach($invoiceOrderSurcharges as $key => $value){
//                        $invoiSurcharges[$key]['id'] = $value['id'];
//                        $invoiSurcharges[$key]['code'] = $value['surchargeCode'];
//                        $invoiSurcharges[$key]['price'] = $value['price'];
//                    }
//
//                    $invoi_data['branchId']         = $result['branchId'];
//                    $invoi_data['customerId']       = $result['customerId'];
//                    $invoi_data['discount']         = $result['discount'];
//                    $invoi_data['totalPayment']     = $result['totalPayment'];
//                    $invoi_data['soldById']         = $result['soldById'];
//                    $invoi_data['orderId']          = $result['id'];
//                    $invoi_data['invoiceDetails']   = $invoiceDetails;
//                    $invoi_data['deliveryDetail']   = array(
//                        'status' => 2,
//                        'surchages' => $invoiSurcharges
//                    );
//                }
//                $result_kov = $this->kiotviet_call(RETAILER, $this->kiotviet_token, '/invoices', $invoi_data, 'POST');
//                $result_kov = json_decode($result_kov, true);
//
//                if(isset($result_kov['id'])){
//                    $params['data']['id']       = $contract['id'];
//                    $params['data']['shipped']  = 1;
//                    $this->getServiceLocator()->get('Admin\Model\ContractTable')->saveItem($params, array('task' => 'update-shipped'));
//                    $contract_code_success[] = $contract['code'];
//                }
//                else{
//                    $contract_code_error[] = $contract['code'].'('.$result_kov['responseStatus']['message'].')';
//                }
//            }
//            else{
//                $contract_code_error[] = $contract['code'];
//            }
//        }
//
//        if(!empty($contract_code_success)){
//            $this->flashMessenger()->addSuccessMessage('Các đơn đã cập nhật số lượng thành công sang Kiotviet '.implode(', ', $contract_code_success) );
//        }
//        if(!empty($contract_code_error)){
//            $this->flashMessenger()->addSuccessMessage('Chưa cập nhật thành công thành công '.implode(', ', $contract_code_error) );
//        }
//
//        $this->goRoute(['action' => 'index-accounting']);
//    }
//
//    // Xác nhận đã nhận hoàn đơn hàng
//    public function returnedAction() {
//        $result = $this->getTable()->saveItem($this->_params, array('task' => 'returned'));
//        $this->flashMessenger()->addSuccessMessage('Xác nhận hoàn '.$result.' đơn hàng thành công');
//        $this->goRoute();
//    }
//
//    // Khóa đơn hàng
//    public function lockAction() {
//        $result = $this->getTable()->saveItem($this->_params, array('task' => 'lock'));
//        $this->flashMessenger()->addSuccessMessage('Khóa '.$result.' đơn hàng thành công');
//        $this->goRoute();
//    }
//
//    // Mở khóa đơn hàng
//    public function unlockAction() {
//        $result = $this->getTable()->saveItem($this->_params, array('task' => 'unlock'));
//        $this->flashMessenger()->addSuccessMessage('Mở khóa '.$result.' đơn hàng thành công');
//        $this->goRoute();
//    }
//
//    // đã Thanh toán giá vốn
//    public function paidCostAction() {
//        $result = $this->getTable()->saveItem($this->_params, array('task' => 'paidcost'));
//        $this->flashMessenger()->addSuccessMessage('Đã xác nhận thanh toán giá vốn '.$result.' đơn hàng thành công');
////        $this->goRoute();
//        $this->goUrl('/xreport/index/index/id/acounting/code/import/');
//    }
//
//    // Chưa thanh toán giá vốn
//    public function noPaidCostAction() {
//        $result = $this->getTable()->saveItem($this->_params, array('task' => 'nopaidcost'));
//        $this->flashMessenger()->addSuccessMessage('Bỏ xác nhận thanh toán giá vốn '.$result.' đơn hàng thành công');
////        $this->goRoute();
//        $this->goUrl('/xreport/index/index/id/acounting/code/import/');
//    }
//
//    // Thêm lịch sử chăm sóc đơn hàng
//    public function addHistoryContractAction() {
//        $myForm = new \Admin\Form\Contract\AddHistoryContract($this->getServiceLocator(), $this->_params);
//
//        if(!empty($this->_params['data']['id'])) {
//            $contract = $this->getServiceLocator()->get('Admin\Model\ContractTable')->getItem(array('id' => $this->_params['data']['id']));
//            if($contract['lock']){
//                return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'lock', 'type' => 'modal'));
//            }
//        } else {
//            return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'not-found', 'type' => 'modal'));
//        }
//
//        if($this->getRequest()->isPost()){
//            if($this->_params['data']['modal'] == 'success') {
//                $myForm->setInputFilter(new \Admin\Filter\Contract\AddHistoryContract($this->_params));
//                $myForm->setData($this->_params['data']);
//
//                if($myForm->isValid()){
//                    $this->_params['data'] = $myForm->getData(FormInterface::VALUES_AS_ARRAY);
//                    $this->_params['item'] = $contract;
//
//                    $this->getServiceLocator()->get('Admin\Model\ContractTable')->saveItem($this->_params, array('task' => 'update-history-contract'));
//                    $this->flashMessenger()->addSuccessMessage('Cập nhật dữ liệu thành công');
//                    echo 'success';
//                    return $this->response;
//                }
//            } else {
//                $myForm->setData($this->_params['data']);
//            }
//        } else {
//            return $this->redirect()->toRoute('routeAdmin/default', array('controller' => 'notice', 'action' => 'not-found'));
//        }
//        $history_contract = unserialize($contract['history_contract']);
//        if(!empty($history_contract)){
//            $history_contract = array_reverse($history_contract);
//        }
//
//
//        $this->_viewModel['myForm']           = $myForm;
//        $this->_viewModel['history_contract'] = $history_contract;
//        $this->_viewModel['user']             = $this->getServiceLocator()->get('Admin\Model\UserTable')->listItem(null, array('task' => 'cache'));
//        $this->_viewModel['caption']          = 'Lịch sử chăm sóc đơn hàng';
//
//        $viewModel = new ViewModel($this->_viewModel);
//        $viewModel->setTerminal(true);
//
//        return $viewModel;
//    }
//
//    // Sửa ngày xuất kho
//    public function editShippedDateAction() {
//        $myForm = new \Admin\Form\Contract\ShippedDate($this->getServiceLocator(), $this->_params);
//        $dateFormat = new \ZendX\Functions\Date();
//
//        if(!empty($this->_params['data']['id'])) {
//            $contract = $this->getServiceLocator()->get('Admin\Model\ContractTable')->getItem(array('id' => $this->_params['data']['id']));
//            $contract['shipped_date'] = $dateFormat->formatToView($contract['shipped_date']);
//            $myForm->setData($contract);
//            if($contract['lock']){
//                return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'lock', 'type' => 'modal'));
//            }
//        } else {
//            return $this->redirect()->toRoute('routeAdmin/type', array('controller' => 'notice', 'action' => 'not-found', 'type' => 'modal'));
//        }
//
//        if($this->getRequest()->isPost()){
//            if($this->_params['data']['modal'] == 'success') {
//                $myForm->setInputFilter(new \Admin\Filter\Contract\ShippedDate($this->_params));
//                $myForm->setData($this->_params['data']);
//
//                if($myForm->isValid()){
//                    $this->_params['data'] = $myForm->getData(FormInterface::VALUES_AS_ARRAY);
//                    $this->_params['data']['shipped_date'] = $dateFormat->formatToData($this->_params['data']['shipped_date']);
//                    $this->_params['item'] = $contract;
//                    $this->getServiceLocator()->get('Admin\Model\ContractTable')->saveItem($this->_params, array('task' => 'update-item'));
//                    $this->flashMessenger()->addSuccessMessage('Cập nhật dữ liệu thành công');
//                    echo 'success';
//                    return $this->response;
//                }
//            } else {
//                $myForm->setData($this->_params['data']);
//            }
//        } else {
//            return $this->redirect()->toRoute('routeAdmin/default', array('controller' => 'notice', 'action' => 'not-found'));
//        }
//
//        $this->_viewModel['myForm']     = $myForm;
//        $this->_viewModel['contract']   = $contract;
//        $this->_viewModel['caption']    = 'Sửa ngày xuất kho';
//
//        $viewModel = new ViewModel($this->_viewModel);
//        $viewModel->setTerminal(true);
//
//        return $viewModel;
//    }
//
//    // Cập nhật thông tin đơn hàng
//    public function updateAction() {
//        $items = $this->getTable()->listItem($this->_params, array('task' => 'list-all'));
//        foreach ($items as $contract){
////            // Cập nhật ngày hoàn thành cho đơn hàng
////            $status_history = !empty($contract['status_history']) ? unserialize($contract['status_history']) : array();
////            $date_success = null;
////            if(!empty($contract['ghtk_status'])){
////                if ($contract['unit_transport'] == '5sauto'){ // Đơn hàng tự giao
////                    if($contract['ghtk_status'] == 5 || $contract['ghtk_status'] == 6  || $contract['ghtk_status'] == 501){
////                        $date_success = $contract['created'];
////                    }
////                }
////                else{
////                    foreach($status_history as $status){
////                        if($contract['unit_transport'] == 'viettel'){
////                            if($status['ORDER_STATUS'] == 501){
////                                $date_success = $status['created'];
////                            }
////                        }
////                        elseif ($contract['unit_transport'] == 'ghtk'){
////                            if($status['status_id'] == 5 || $status['status_id'] == 6){
////                                $date_success = $status['created'];
////                            }
////                        }
////                    }
////                }
////            }
////            if($date_success){
////                $this->getTable()->saveItem(array('data' => array('id' => $contract['id'], 'date_success' => $date_success)), array('task' => 'update-contract-succes'));
////            }
//
//            // Cập nhật giá vốn crm cho đơn hàng
//            $options = !empty($contract['options']) ? unserialize($contract['options']) : array();
//            if(count($options['product'])){
//                foreach ($options['product'] as $key_p => $product){
//                    $item_inven = $this->getServiceLocator()->get('Admin\Model\KovProductBranchTable')->getItem(array('productId' => $product['product_id'], 'branchId' => $contract['sale_branch_id']));
//                    if($item_inven){
//                        $options['product'][$key_p]['cost_new']        = $item_inven['cost_new'];
//                    }
//                }
//            }
//            $this->getTable()->saveItem(array('data' => array('id' => $contract['id'], 'options' => $options)), array('task' => 'update-cost-new'));
//        }
//
//        $ssFilter = new Container(__CLASS__.'update');
//        $myForm	= new \Admin\Form\Search\Contract($this, $this->_params);
//        $myForm->setData($this->_params['ssFilter']);
//        $user_branch = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->getItem(['id' => $this->_params['ssFilter']['filter_sale_branch']]);
//
//        $this->_viewModel['myForm']	                = $myForm;
//        $this->_viewModel['items']                  = $this->getTable()->listItem($this->_params, array('task' => 'list-all'));;
//        $this->_viewModel['count']                  = $this->getTable()->countItem($this->_params, array('task' => 'list-all'));
//        $this->_viewModel['user']                   = $this->getServiceLocator()->get('Admin\Model\UserTable')->listItem(null, array('task' => 'cache'));
//        $this->_viewModel['sale_group']             = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'lists-group')), array('task' => 'cache'));
//        $this->_viewModel['sale_branch']            = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sale-branch')), array('task' => 'cache'));
//        $this->_viewModel['location_city']          = $this->getServiceLocator()->get('Admin\Model\LocationsTable')->listItem(array('level' => 1), array('task' => 'cache'));
//        $this->_viewModel['location_district']      = $this->getServiceLocator()->get('Admin\Model\LocationsTable')->listItem(array('level' => 2), array('task' => 'cache'));
//        $this->_viewModel['location_town']          = $this->getServiceLocator()->get('Admin\Model\LocationsTable')->listItem(array('level' => 3), array('task' => 'cache'));
//        $this->_viewModel['shippers']               = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'shipper')), array('task' => 'cache'));
//
//        $this->_viewModel['status_check']           = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'ghtk-status')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
//        $this->_viewModel['status_check_vtp']       = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'viettel-status')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
//        $this->_viewModel['status_accounting']      = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'status-acounting')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
//        $this->_viewModel['status_sales']           = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'status')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
//        $this->_viewModel['caption']                = 'Đơn hàng - Danh sách';
//
//        return new ViewModel($this->_viewModel);
//    }
//    // Cập nhật thông tin đơn hàng
//    public function delAction() {
//        $ssFilter = new Container(__CLASS__.'del');
//        $myForm	= new \Admin\Form\Search\Contract($this, $this->_params);
//        $myForm->setData($this->_params['ssFilter']);
//        $user_branch = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->getItem(['id' => $this->_params['ssFilter']['filter_sale_branch']]);
//        $this->_params['ssFilter']['filter_delete'] = 1;
//
//        $this->_viewModel['myForm']	                = $myForm;
//        $this->_viewModel['items']                  = $this->getTable()->listItem($this->_params, array('task' => 'list-all'));;
//        $this->_viewModel['count']                  = $this->getTable()->countItem($this->_params, array('task' => 'list-all'));
//        $this->_viewModel['user']                   = $this->getServiceLocator()->get('Admin\Model\UserTable')->listItem(null, array('task' => 'cache'));
//        $this->_viewModel['sale_group']             = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'lists-group')), array('task' => 'cache'));
//        $this->_viewModel['sale_branch']            = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sale-branch')), array('task' => 'cache'));
//        $this->_viewModel['location_city']          = $this->getServiceLocator()->get('Admin\Model\LocationsTable')->listItem(array('level' => 1), array('task' => 'cache'));
//        $this->_viewModel['location_district']      = $this->getServiceLocator()->get('Admin\Model\LocationsTable')->listItem(array('level' => 2), array('task' => 'cache'));
//        $this->_viewModel['location_town']          = $this->getServiceLocator()->get('Admin\Model\LocationsTable')->listItem(array('level' => 3), array('task' => 'cache'));
//        $this->_viewModel['shippers']               = $this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'shipper')), array('task' => 'cache'));
//
//        $this->_viewModel['status_check']           = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'ghtk-status')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
//        $this->_viewModel['status_check_ghn']       = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'ghn-status')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
//        $this->_viewModel['status_check_vtp']       = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'viettel-status')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
//        $this->_viewModel['status_accounting']      = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'status-acounting')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
//        $this->_viewModel['status_sales']           = \ZendX\Functions\CreateArray::create($this->getServiceLocator()->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'status')), array('task' => 'cache')), array('key' => 'alias', 'value' => 'object'));
//        $this->_viewModel['caption']                = 'Đơn hàng đã xóa - Danh sách';
//
//        return new ViewModel($this->_viewModel);
//    }
}


