<?php
// models/admin/ApprovedMember.php
class ApprovedMember {

    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    private function normalizeArabic($text) {
        return str_replace(
            ['أ','إ','آ','ى','ئ','ؤ','ة','ـ'],
            ['ا','ا','ا','ي','ي','و','ه',''],
            $text
        );
    }

    
    public function getAll(?string $search = null, ?string $status = null): array {

        $sql = "SELECT * FROM v_approved_members WHERE 1=1";
        $params = [];

        // . منطق البحث العربي الذكي
        if (!empty($search)) {

            $searchNorm = $this->normalizeArabic($search);
            $words = explode(" ", $searchNorm);

            foreach ($words as $i => $word) {
                if (empty($word)) continue; 

                // منطق البحث متعدد الشروط (Normalization SQL side + Standard fields)
                $sql .= " AND (
                    REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(full_name,
                        'أ','ا'),'إ','ا'),'آ','ا'),'ى','ي'),'ئ','ي'),'ة','ه') LIKE :w$i
                    OR national_id LIKE :w$i
                    OR email LIKE :w$i
                    OR member_code LIKE :w$i 
                )";

                $params[":w$i"] = "%$word%";
            }
        }

        // . منطق فلترة الحالة
        if (!empty($status)) {

            $sql .= " AND application_status = :status"; 
            $params[':status'] = $status;
        }

        $sql .= " ORDER BY reviewed_at DESC";

        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("DB Error in ApprovedMember::getAll: " . $e->getMessage());
            return [];
        }
    }

    public function getById(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM v_approved_members WHERE member_id = :id");
        $stmt->execute([':id' => $id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }
}