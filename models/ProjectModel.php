<?php

namespace models;

use core\Core;

class ProjectModel
{
    protected $db;

    public function __construct()
    {
        $this->db = \core\Core::getInstance()->db;
    }

    public function addProject($clientId, $categoryId, $title, $description, $budget)
    {
        return $this->db->addProject($clientId, $categoryId, $title, $description, $budget);
    }

    public function getProjectById($id)
    {
        $sql = "SELECT p.*, c.name as category_name, c.icon as category_icon, u.name as client_name 
                FROM projects p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN users u ON p.client_id = u.id
                WHERE p.id = :id";

        $stmt = $this->db->query($sql, [':id' => $id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }


    public function takeProject($projectId, $freelancerId)
    {
        $sql = "UPDATE projects 
                SET status = 'in_progress', freelancer_id = :freelancer_id 
                WHERE id = :id AND status = 'open'";

        $stmt = $this->db->query($sql, [
            ':freelancer_id' => $freelancerId,
            ':id' => $projectId
        ]);

        return $stmt->rowCount() > 0;
    }

    public function addProposal($projectId, $freelancerId, $coverLetter, $price)
    {
        $sql = "INSERT INTO proposals (project_id, freelancer_id, cover_letter, price, created_at) 
                VALUES (:project_id, :freelancer_id, :cover_letter, :price, NOW())";

        $stmt = $this->db->query($sql, [
            ':project_id' => $projectId,
            ':freelancer_id' => $freelancerId,
            ':cover_letter' => $coverLetter,
            ':price' => $price
        ]);

        return $stmt->rowCount() > 0;
    }

    public function getProjectsByClientId($clientId)
    {
        $sql = "SELECT * FROM projects WHERE client_id = :client_id ORDER BY created_at DESC";
        $stmt = $this->db->query($sql, [':client_id' => $clientId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getProjectsByFreelancerId($freelancerId)
    {
        $sql = "SELECT p.*, u.name as client_name 
                FROM projects p
                LEFT JOIN users u ON p.client_id = u.id
                WHERE p.freelancer_id = :freelancer_id 
                ORDER BY p.created_at DESC";

        $stmt = $this->db->query($sql, [':freelancer_id' => $freelancerId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function assignFreelancer($projectId, $freelancerId)
    {
        $sql = "UPDATE projects 
                SET freelancer_id = :freelancer_id, 
                    status = 'in_progress' 
                WHERE id = :project_id";

        $stmt = $this->db->query($sql, [
            ':freelancer_id' => $freelancerId,
            ':project_id' => $projectId
        ]);

        return true;
    }

    public function getProposalsByProjectId($projectId)
    {
        $sql = "SELECT p.*, u.name as freelancer_name 
                FROM proposals p
                LEFT JOIN users u ON p.freelancer_id = u.id
                WHERE p.project_id = :project_id
                ORDER BY p.created_at DESC";

        $stmt = $this->db->query($sql, [':project_id' => $projectId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function completeProject($projectId, $freelancerId)
    {
        $sql = "UPDATE projects 
                SET status = 'completed' 
                WHERE id = :project_id AND freelancer_id = :freelancer_id";

        $stmt = $this->db->query($sql, [
            ':project_id' => $projectId,
            ':freelancer_id' => $freelancerId
        ]);

        return true;
    }

    public function getOpenProjectsByClientId($clientId)
    {
        $sql = "SELECT * FROM projects WHERE client_id = :client_id AND status = 'open' ORDER BY created_at DESC";
        $stmt = $this->db->query($sql, [':client_id' => $clientId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

}