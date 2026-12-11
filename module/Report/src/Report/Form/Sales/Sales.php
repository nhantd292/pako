<?php
namespace Report\Form\Sales;
use \Zend\Form\Form as Form;

class Sales extends Form{
    
	public function __construct($sm, $params = null){

        $products = $params['products'];
		parent::__construct();
		
		// FORM Attribute
		$this->setAttributes(array(
			'action'	=> '',
			'method'	=> 'POST',
			'class'		=> 'horizontal-form',
			'role'		=> 'form',
			'name'		=> 'adminForm',
			'id'		=> 'adminForm',
		));
		
		// Ngày bắt đầu
		$this->add(array(
		    'name'			=> 'date_begin',
		    'type'			=> 'Text',
		    'attributes'	=> array(
		        'class'			=> 'form-control date-picker',
		        'placeholder'	=> 'Từ ngày'
		    )
		));
		
		// Ngày kết thúc
		$this->add(array(
		    'name'			=> 'date_end',
		    'type'			=> 'Text',
		    'attributes'	=> array(
		        'class'			=> 'form-control date-picker',
		        'placeholder'	=> 'Đến ngày'
		    )
		));
		
		// Danh mục sản phẩm
		$this->add(array(
		    'name'			=> 'product_cat_id',
		    'type'			=> 'Select',
		    'attributes'	=> array(
		        'class'		=> 'form-control select2 select2_basic',
		    ),
		    'options'		=> array(
		        'empty_option'	=> '- Sản phẩm -',
                'value_options'	=> $products,
		    )
		));

        $this->add(array(
            'name'			=> 'product_group_id',
            'type'			=> 'Select',
            'attributes'	=> array(
                'class'		=> 'form-control select2 select2_basic',
            ),
            'options'		=> array(
                'empty_option'	=> '- Sản phẩm quan tâm -',
                'value_options'	=> \ZendX\Functions\CreateArray::create($sm->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'product-group')), array('task' => 'cache')), array('key' => 'id', 'value' => 'name')),
            )
        ));

		// Cơ sở
		$this->add(array(
		    'name'			=> 'sale_branch_id',
		    'type'			=> 'Select',
		    'attributes'	=> array(
		        'class'		=> 'form-control select2 select2_basic',
		    ),
		    'options'		=> array(
		        'empty_option'	=> '- Cơ sở -',
		        'value_options'	=> \ZendX\Functions\CreateArray::create($sm->get('Admin\Model\DocumentTable')->listItem(array('where' => array('code' => 'sale-branch')), array('task' => 'cache')), array('key' => 'id', 'value' => 'name')),
		    )
		));
		
		// Đội nhóm
		$this->add(array(
		    'name'			=> 'sale_group_id',
		    'type'			=> 'Text',
		    'attributes'	=> array(
		        'class'		          => 'form-control select2 select2_advance',
		        'value'               => '',
		        'data-table'          => TABLE_DOCUMENT,
		        'data-id'             => 'id',
		        'data-text'           => 'name,content',
		        'data-parent'         => '',
		        'data-parent-field'   => 'document_id',
                'data-where_type'     => 'sales',
		    ),
		));

        // Nhân viên sales
        $this->add(array(
            'name'			=> 'sale_id',
            'type'			=> 'Select',
            'attributes'	=> array(
                'class'		=> 'form-control select2 select2_basic',
                'multiple'  => 'multiple',
                'data-placeholder'  => 'Nhân viên Sale',
            ),
            'options'		=> array(
//                'empty_option'	=> '- Nhân viên sales -',
                'value_options'	=> \ZendX\Functions\CreateArray::create($sm->get('Admin\Model\UserTable')->listItem(array('company_department_id' => 'sales', 'sale_group_id' => $params['sale_group_id']), array('task' => 'list-user-department')), array('key' => 'id', 'value' => 'name')),
            )
        ));

        // Nhân viên giục đơn
        $this->add(array(
            'name'			=> 'delivery_id',
            'type'			=> 'Select',
            'attributes'	=> array(
                'class'		=> 'form-control select2 select2_basic',
            ),
            'options'		=> array(
                'empty_option'	=> '- Nhân viên giục đơn -',
                'value_options'	=> \ZendX\Functions\CreateArray::create($sm->get('Admin\Model\UserTable')->listItem(array('company_department_id' => 'giuc-don', 'sale_group_id' => $params['sale_group_id']), array('task' => 'list-user-department')), array('key' => 'id', 'value' => 'name')),
            )
        ));

        $this->add(array(
            'name'			=> 'production_type_id',
            'type'			=> 'Select',
            'attributes'	=> array(
                'class'		=> 'form-control select2 select2_basic',
            ),
            'options'		=> array(
                'empty_option'	=> '- Loại đơn -',
                'disable_inarray_validator' => true,
                'value_options'	=> \ZendX\Functions\CreateArray::create($sm->get('Admin\Model\DocumentTable')->listItem(array( "where" => array( "code" => "production-type" )), array('task' => 'cache')), array('key' => 'id', 'value' => 'name')),
            ),
        ));

        // Nhóm khách hàng
        $this->add(array(
            'name'			=> 'customer_type',
            'type'			=> 'Select',
            'attributes'	=> array(
                'multiple'	=> true,
                'class'		=> 'form-control select2 select2_basic',
                'data-placeholder'  => 'Nhóm khách hàng',
            ),
            'options'		=> array(
//		        'empty_option'	=> '- Sản phẩm-',
                'value_options'	=> \ZendX\Functions\CreateArray::create($sm->get('Admin\Model\CustomerTypeTable')->listItem(array('ssFilter' => array()), array('task' => 'list-item', 'paginator' => false)), array('key' => 'id', 'value' => 'name')),
            )
        ));

        $userInfo = new \ZendX\System\UserInfo();
        $userInfo = $userInfo->getUserInfo();
        $permission_ids = explode(',', $userInfo['permission_ids']);
        $filter_user_id = '';
        if(!in_array(SYSTEM, $permission_ids) && !in_array(ADMIN, $permission_ids) && !in_array(ACCOUNTING, $permission_ids)){
            $filter_user_id = $userInfo['id'];
        }
        $this->add(array(
            'name'       => 'customer_id',
            'type'       => 'Text',
            'attributes'   => array(
                'class'             => 'form-control select2_advance',
                'id'                => 'customer_id',
                'data-placeholder'  => 'Khách hàng',
                'data-table'        => TABLE_CONTACT,
                'data-where_user_id'=> $filter_user_id,
                'data-type'         => "like",
                'data-type_value'   => "user_id, user_ids",
                'data-text'         => 'name, phone',
                'data-where-status' => 1,
            )
        ));
		
		// Submit
		$this->add(array(
		    'name'			=> 'submit',
		    'type'			=> 'Button',
		    'options' => array(
                'label' => 'Lọc',
            ),
		    'attributes'	=> array(
		        'class'		=> 'btn btn-sm green',
		    ),
		));
	}
}