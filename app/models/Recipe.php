<?php
 class Recipe{

    private int $id ;
    private int $user_id;
    private int $category_id;
    private string $title;
    private string $ingredients;
    private string $instructions;
    private int $cook_time;
    private string $created_at;

    private PDO $db;

    public function __construct(PDO $database){
        $this->db = $database;
    }


    public function getId(): int{
        return $this->id;
    }
    public function getUserId(): int{
        return $this->user_id;
    }
    public function getCategory_id(): int{
        return $this->category_id;
    }
    public function getTitle(): string{
        return $this->title;
    }
    public function getIngredients(): string{
        return $this->ingredients;
    }
    public function getInstructions(): string{
        return $this->instructions;
    }
    public function getCookTime(): int{
        return $this->cook_time;
    }
    public function getCreatedAt(): string{
        return $this->created_at;
    }
    public function setId(int $id): void{
        $this->id=$id;
    }
    public function setTitle(string $title): void{
        $this->title=$title;
    }
    public function setIngredients(string $ingredients): void{
        $this->ingredients=$ingredients;
    }
    public function setInstructions(string $instructions): void{
        $this->instructions=$instructions;
    }
    public function setUserId(int $user_id): void{
        $this->user_id=$user_id;
    }
    public function setCategoryId(int $category_id): void{
        $this->category_id=$category_id;
    }
    public function setCookTime(int $cook_time): void{
        $this->cook_time=$cook_time;
    }
    public function setCreatedAt(string $created_at): void{
        $this->created_at=$created_at;
    }


    public function findById(int $id): ?Recipe
        {
            try {
                $stmt = $this->db->prepare("
                    SELECT * from recipes
                    where id = ?
                ");

                $stmt->execute([$id]);
                $row = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$row) {
                    return null;
                }

                $recipe = new Recipe($this->db);
                $recipe->setId($row['id']);
                $recipe->setUserId($row['user_id']);
                $recipe->setCategoryId($row['category_id']);
                $recipe->setTitle($row['title']);
                $recipe->setIngredients($row['ingredients']);
                $recipe->setInstructions($row['instructions']);
                $recipe->setCookTime($row['cook_time']);
                $recipe->setCreatedAt($row['created_at']);

                return $recipe;
            } catch (PDOException $e) {
                error_log("Database error in findById: " . $e->getMessage());
                return null;
            }
        }
        public function findAll(): array
        {
            try {
                $stmt = $this->db->query("SELECT * FROM recipes ORDER BY created_at DESC");
                $recipes = [];

                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $recipe = new Recipe($this->db);
                    $recipe->setId($row['id']);
                    $recipe->setUserId($row['user_id']);
                    $recipe->setCategoryId($row['category_id']);
                    $recipe->setTitle($row['title']);
                    $recipe->setIngredients($row['ingredients']);
                    $recipe->setInstructions($row['instructions']);
                    $recipe->setCookTime($row['cook_time']);
                    $recipe->setCreatedAt($row['created_at']);

                    $recipes[] = $recipe;
                }

                return $recipes;
            } catch (PDOException $e) {
                error_log("Database error in findAll: " . $e->getMessage());
                return [];
            }
        }
     

        public function create(): bool
        {
            try {
                $stmt = $this->db->prepare("
                    INSERT INTO recipes (user_id, category_id, title, ingredients, instructions, cook_time)
                    VALUES (?, ?, ?, ?, ?, ?)
                ");

                return $stmt->execute([
                    $this->user_id,
                    $this->category_id,
                    $this->title,
                    $this->ingredients,
                    $this->instructions,
                    $this->cook_time
                ]);
            } catch (PDOException $e) {
                error_log("Database error in create: " . $e->getMessage());
                return false;
            }
        } 
        
        pubic function save(): bool
        {
            if ($this->id) {
                // Update existing recipe
                try {
                    $stmt = $this->db->prepare("
                        UPDATE recipes
                        SET user_id = ?, category_id = ?, title = ?, ingredients = ?, instructions = ?, cook_time = ?
                        WHERE id = ?
                    ");

                    return $stmt->execute([
                        $this->user_id,
                        $this->category_id,
                        $this->title,
                        $this->ingredients,
                        $this->instructions,
                        $this->cook_time,
                        $this->id
                    ]);
                } catch (PDOException $e) {
                    error_log("Database error in save (update): " . $e->getMessage());
                    return false;
                }
            } else {
                // Create new recipe
                return $this->create();
            }
        }

    public function delete(): bool
        {
            if (!$this->id) {
                return false;
            }

            try {
                $stmt = $this->db->prepare("DELETE FROM recipes WHERE id = ?");
                return $stmt->execute([$this->id]);
            } catch (PDOException $e) {
                error_log("Database error in delete: " . $e->getMessage());
                return false;
            }
        }
        


 }




?>