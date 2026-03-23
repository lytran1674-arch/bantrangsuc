<?php
// $router->get('/','HomeController@index');
$router->get('/','HomeController@index');
$router->get('/landingpage','HomeController@landingpage');
$router->get('/home','HomeController@home');

//Bai tap tuan
$router->get('/baitaptuan2','BaiTapTuanController@baitaptuan2');
$router->get('/baitaptuan3','BaiTapTuanController@baitaptuan3');
$router->get('/baitaptuan4','BaiTapTuanController@baitaptuan4');
$router->get('/baitaptuan5','BaiTapTuanController@baitaptuan5');
$router->get('/baitaptuan6','BaiTapTuanController@baitaptuan6');
$router->get('/baitaptuan7','BaiTapTuanController@baitaptuan7');
$router->get('/baitaptuan8','BaiTapTuanController@baitaptuan8');

//Admin
//$router->get('/dashboard','AdminController@dashboard');
$router->get('/thongtinadmin','AdminController@thongTinAdmin');
$router->get('tatcadonhang_admin','AdminController@tatcadonhang_admin');
$router->post('/update_admin','AdminController@updateAdmin');
$router->get('/logout_admin','AuthController@logout_admin');

$router->get('/login','AuthController@showlogin_admin');
$router->post('/login','AuthController@login_admin');
// Tất cả sản phẩm (admin)
//$router->get('/', 'SanPhamADController@index');
$router->get('/sanphamcuatoi','SanPhamADController@sanphamcuatoi');
// Thêm sản phẩm (admin)
$router->get('/admin/add','SanPhamADController@showAdd');
$router->post('/admin/add','SanPhamADController@add');
// Cập nhật sản phẩm
$router->get('/admin/update','SanPhamADController@showedit');
$router->post('/admin/update','SanPhamADController@edit');

// Xóa sản phẩm
$router->get('/admin/delete', 'SanPhamADController@delete');

//Test hash password
//$router->get('/hash','AuthController@hash');

// echo "File router web";
// echo "<pre>";
// print_r($router->getRoutes());
// echo "</pre>";

//Khách hàng
$router->get('/register','AuthController@showRegister_khachhang');
$router->post('/register','AuthController@register');
$router->get('/login_khachhang','AuthController@showlogin_khachhang');
$router->post('/login_khachhang','AuthController@login_khachhang');
$router->get('/logout_khachhang','AuthController@logout_khachhang');
$router->get('/showProfileUser','KhachHangController@showProfileUser');
$router->post('/showProfileUser','KhachHangController@updateProfileUser');

//Product
$router->get('/products','ProductController@list');
$router->get('/product_detail','ProductController@detail');

// Loại sản phẩm
$router->get('/loaisanpham','LoaiSPController@loaisanpham');
$router->get('/admin/addLSP','LoaiSPController@showAddLSP');
$router->post('/admin/addLSP','LoaiSPController@addLSP');
$router->get('/admin/updateloai','LoaiSPController@showeditLSP');
$router->post('/admin/updateloai','LoaiSPController@editLSP');
$router->get('/admin/deleteloai','LoaiSPController@deleteloai');

//Cart
$router->get('/cart','CartController@showCart');
$router->post('/add_to_cart','CartController@addToCart');
$router->get('/remove_cart','CartController@removeCart');

//Checkout
$router->get('/checkout','DonHangController@showCheckout');
$router->post('/checkout','DonHangController@processCheckout');
$router->get('/order_confirmation', 'DonHangController@orderConfirmation');
$router->get('/clear_order', 'DonHangController@clearOrder');

//Search
$router->get('/search','ProductController@search');
$router->post('/search','ProductController@searchSP');


//tất cả sản phẩm(user)
//$router->get('/', 'SanPhamController@index');
//$router->get('/sanphams', 'SanPhamADController@sanpham1');











