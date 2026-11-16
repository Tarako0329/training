<?php
	require_once "config.php";

	//トランザクション処理
	if(isset($_SESSION['USER_ID'])){
		$id = $_SESSION['USER_ID'];
	}else if (check_auto_login($_COOKIE['token'])===true) {
		$id = $_SESSION['USER_ID'];
	}else{
		header("Location: index.php", true, 303);
		exit();
	}
	
	if($_POST["btn"] == "w_ins_bt"){
		//体組織記録画面の「記録」ボタン
		try{
			U::log("\$POST",$_POST);
			//デリイン（１日１件）
			$db->begin_tran();

			$sibo = U::exist($_POST["sibo"])?$_POST["sibo"]: 0;
			$weight = U::exist($_POST["weight"])?$_POST["weight"]: 0;
			$memo = U::exist($_POST["memo"])?$_POST["memo"]: 0;
			
			$sql = "DELETE from taisosiki where id = :id and ymd = :ymd;";
			$db->UP_DEL_EXEC($sql,[":id"=>$id,":ymd"=>$_POST["ymd"]]);
			$db->INSERT("taisosiki",[
				"id" => $id,
				"ymd" => $_POST["ymd"],
				"weight" => $weight ?? 0,
				"taisibou" => $sibo ?? 0,
				"memo" => $memo ?? ""
			]);

			
			$db->commit_tran();
		}catch(\Throwable $e){
			$db->Exception_rollback($e,"体組織記録登録に失敗");
		}
		//リダイレクト
		header("Location: graph_taisosiki.php", true, 303);
		exit();
	} 
	//リダイレクト
	exit();
?>