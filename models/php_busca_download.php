<?php
	session_start();
	require 'dbcon_asternic.php';

    $uniqueid_new = $_POST['variable'];

	$stmt = mysqli_prepare(
        $con_asternic_b,
        "SELECT calldate, uniqueid, recordingfile FROM asteriskcdrdb.cdr WHERE uniqueid = ?;"
    );

	mysqli_stmt_bind_param($stmt, "s", $uniqueid_new);
    mysqli_stmt_execute($stmt);

	/* bind dos campos retornados */
	mysqli_stmt_bind_result(
		$stmt,
		$calldate,
		$uniqueid,
		$recordingfile
	);

	$json = '[';

	while (mysqli_stmt_fetch($stmt))
	{
			$recordFile = $recordingfile;
			if (substr($recordingfile,1,10) == 'var/spool/'){
				$recordFile = substr($recordingfile,39,80);
			}
			$calldate = substr($calldate,0,10);
			$json .= '{"UniqueId":"' . $uniqueid
                . '","CallDate":"' . str_replace("-", "/", $calldate)
                . '","RecordingFile":"' . $recordFile
                . '"}';
	}       
    mysqli_stmt_close($stmt);

	mysqli_close($con_asternic); // Fecho a conexão
	mysqli_close($con_asternic_b); // Fecho a conexão
	mysqli_close($con_asternic_stats); // Fecho a conexão

	$json_final_download = rtrim($json, ",");
	$json_final_download .= "]";

	echo $json_final_download;

?>