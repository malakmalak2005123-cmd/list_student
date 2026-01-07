<?php 
require_once 'postPost.php';
class postController{
    public function show($postName){
        //nlghaw 3la lmodel 
        $model=new $postPost();

        $post=$model->getPost($postName);

        include"postView.php";

    }}
    $app=new $postController();
    $app->show("iphone");