<?php

namespace App;

class ShoppingItem
{
    public function create()
    {
        if (!isset($_POST['addNewItemBtn'])) return;
        $itemInput = $_POST['itemInput'];
        $userId = $_SESSION['User_ID'];
        $date = date("Y-m-d H:i:s");
        $insertQuery = "INSERT INTO `shopping_list` VALUES (NULL,?,0,?,?)";
        $myDB = new DB();
        $stmtObj = $myDB->connection->prepare($insertQuery);
        $stmtObj->bind_param("sis", $itemInput, $userId, $date);
        $checkQuery = $stmtObj->execute();
        if ($checkQuery) {
            $_SESSION['itemCreated'] = "Item Created Successfully";
            header('Location: ItemView.php');
        } else {
            Alert::printMessage('Error creating item', 'danger');
        }
    }

    public function viewTodaysItems()
    {
        $date = date("Y-m-d");
        $userId = $_SESSION['User_ID'];
        $selectQuery = "SELECT * FROM `shopping_list` WHERE DATE(date) = ? AND user_id  = ? ORDER BY is_bought ASC;";
        $myDB = new DB();
        $stmtObj = $myDB->connection->prepare($selectQuery);
        $stmtObj->bind_param("si", $date, $userId);
        $stmtObj->execute();
        return $stmtObj->get_result();
    }

    public function updateItemStatus()
    {
        if (isset($_GET['itemStatus'])) {
            $itemId = $_GET['itemId'];
            $itemNewStatus = $_GET['itemStatus'];
            $userId = $_SESSION['User_ID'];
            $updateQuery = "UPDATE `shopping_list` SET is_bought = ? WHERE id = ? AND user_id = ?;";
            $myDB = new DB();
            $stmtObj = $myDB->connection->prepare($updateQuery);
            $stmtObj->bind_param("iii", $itemNewStatus, $itemId, $userId);
            $stmtObj->execute();
            $_SESSION['itemUpdateStatus'] = "Item Status Updated Successfully";
        }
    }
    public function delete()
    {
        if (isset($_GET['itemToDelete'])) {
            $itemId = $_GET['itemToDelete'];
            $userId = $_SESSION['User_ID'];
            $updateQuery = "DELETE FROM `shopping_list` WHERE id = ? AND user_id = ?;";
            $myDB = new DB();
            $stmtObj = $myDB->connection->prepare($updateQuery);
            $stmtObj->bind_param("ii", $itemId, $userId);
            $stmtObj->execute();
            $_SESSION['itemDelete'] = "Item Deleted Successfully";
        }
    }

    public function getItemById($itemId)
    {
        $userId = $_SESSION['User_ID'];
        $selectQuery = "SELECT item_name FROM `shopping_list` WHERE id = ? AND user_id  = ?";
        $myDB = new DB();
        $stmtObj = $myDB->connection->prepare($selectQuery);
        $stmtObj->bind_param("ii", $itemId, $userId);
        $stmtObj->execute();
        return ($stmtObj->get_result())->fetch_assoc();
    }

    public function update($itemId)
    {
        if (!isset($_POST['updateItemBtn'])) return;
        $itemNewValue = $_POST['itemInput'];
        $userId = $_SESSION['User_ID'];
        $updateQuery = "UPDATE `shopping_list` SET item_name = ? WHERE id = ? AND user_id = ?;";
        $myDB = new DB();
        $stmtObj = $myDB->connection->prepare($updateQuery);
        $stmtObj->bind_param("sii", $itemNewValue, $itemId, $userId);
        $checkQuery = $stmtObj->execute();
        if ($checkQuery) {
            $_SESSION['itemUpdated'] = "Item Updated Successfully";
            header('Location: ItemView.php');
        } else {
            Alert::printMessage('Error updating item', 'danger');
        }
    }


}
