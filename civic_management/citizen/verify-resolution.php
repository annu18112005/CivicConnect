<?php
require_once '../includes/config.php'; require_once '../includes/functions.php'; require_role('citizen');
if($_SERVER['REQUEST_METHOD']!=='POST') redirect('dashboard.php');
$id=(int)($_POST['complaint_id']??0); $decision=$_POST['decision']??''; $rating=max(1,min(5,(int)($_POST['rating']??5))); $comments=trim($_POST['comments']??'');
if(!in_array($decision,['Confirmed','Reopened'],true)) exit('Invalid decision.');
$stmt=$dbh->prepare("SELECT id FROM complaints WHERE id=? AND citizen_id=? AND status='Pending Verification'");
$stmt->execute([$id,current_user()['id']]);
if(!$stmt->fetch()) exit('Complaint is not available for verification.');
$dbh->beginTransaction();
try{
 $stmt=$dbh->prepare("INSERT INTO feedback(complaint_id,citizen_id,rating,comments,verification_status) VALUES(?,?,?,?,?) ON DUPLICATE KEY UPDATE citizen_id=VALUES(citizen_id),rating=VALUES(rating),comments=VALUES(comments),verification_status=VALUES(verification_status)");
 $stmt->execute([$id,current_user()['id'],$rating,$comments,$decision]);
 $newStatus=$decision==='Confirmed'?'Resolved':'Reopened';
 $stmt=$dbh->prepare("UPDATE complaints SET status=? WHERE id=?"); $stmt->execute([$newStatus,$id]);
 log_complaint_update($dbh,$id,(int)current_user()['id'],$newStatus,$comments ?: 'Citizen verification submitted.');
 $stmt=$dbh->prepare("SELECT officer_id FROM complaints WHERE id=?"); $stmt->execute([$id]); $officer=$stmt->fetchColumn();
 if($officer) create_notification($dbh,(int)$officer,$id,"Complaint #{$id} was marked {$newStatus} by the citizen.");
 $dbh->commit(); set_flash("Your response was recorded: {$newStatus}.");
}catch(Throwable $e){$dbh->rollBack(); throw $e;}
redirect('track-complaint.php?id='.$id);
