<?php

namespace tqt97\Builder\Practical;

/**
 * Design Pattern Builder.
 * Mục đích: Xây dựng đối tượng phức tạp từng bước và tạo nhiều cách biểu diễn từ cùng một quy trình.
 * Ví dụ thực tế minh họa cách áp dụng mẫu trong một tình huống gần với ứng dụng.
 */

/**
 * Interface Builder khai báo các bước để ghép câu truy vấn SQL. Mỗi bước trả về chính Builder hiện tại để hỗ trợ gọi nối tiếp, chẳng hạn `$builder->select(...)->where(...)`.
 */
interface SQLQueryBuilder
{
    public function select(string $table, array $fields): SQLQueryBuilder;

    public function where(string $field, string $value, string $operator = '='): SQLQueryBuilder;

    public function limit(int $offset, int $count): SQLQueryBuilder;

    // +100 phương thức cú pháp SQL khác...

    public function getSQL(): string;
}

/**
 * Mỗi Concrete Builder tương ứng với một phương ngữ SQL và có thể triển khai các bước theo cách riêng. Builder này tạo truy vấn tương thích với MySQL.
 */
class MysqlQueryBuilder implements SQLQueryBuilder
{
    protected $query;

    protected function reset(): void
    {
        $this->query = new \stdClass();
    }

    /**
     * Tạo câu truy vấn SELECT cơ sở.
     */
    public function select(string $table, array $fields): SQLQueryBuilder
    {
        $this->reset();
        $this->query->base = "SELECT " . implode(", ", $fields) . " FROM " . $table;
        $this->query->type = 'select';

        return $this;
    }

    /**
     * Thêm điều kiện WHERE.
     */
    public function where(string $field, string $value, string $operator = '='): SQLQueryBuilder
    {
        // Chỉ ghép chuỗi để minh họa Builder; ứng dụng thật nên dùng prepared statement.
        if (!in_array($this->query->type, ['select', 'update', 'delete'])) {
            throw new \Exception("WHERE chỉ có thể được thêm vào SELECT, UPDATE hoặc DELETE");
        }
        $this->query->where[] = "$field $operator '$value'";

        return $this;
    }

    /**
     * Thêm giới hạn LIMIT.
     */
    public function limit(int $offset, int $count): SQLQueryBuilder
    {
        if (!in_array($this->query->type, ['select'])) {
            throw new \Exception("LIMIT chỉ có thể được thêm vào SELECT");
        }
        $this->query->limit = " LIMIT " . $offset . ", " . $count;

        return $this;
    }

    /**
     * Lấy chuỗi truy vấn hoàn chỉnh.
     */
    public function getSQL(): string
    {
        $query = $this->query;
        $sql = $query->base;
        if (!empty($query->where)) {
            $sql .= " WHERE " . implode(' AND ', $query->where);
        }
        if (isset($query->limit)) {
            $sql .= $query->limit;
        }
        $sql .= ";";
        return $sql;
    }
}

/**
 * Builder này tương thích với PostgreSQL. PostgreSQL khá giống MySQL nhưng vẫn có một số khác biệt. Để tái sử dụng mã chung, lớp này kế thừa Builder MySQL và ghi đè một số bước xây dựng.
 */
class PostgresQueryBuilder extends MysqlQueryBuilder
{
    /**
     * Ví dụ, cú pháp LIMIT của PostgreSQL hơi khác.
     */
    public function limit(int $offset, int $count): SQLQueryBuilder
    {
        parent::limit($offset, $count);

        $this->query->limit = " LIMIT " . $count . " OFFSET " . $offset;

        return $this;
    }

    // Còn nhiều phương thức ghi đè khác...
}


/**
 * Client code sử dụng trực tiếp Builder nên không cần Director riêng. Client thường cần truy vấn khác nhau, vì vậy khó tái sử dụng một chuỗi bước xây dựng cố định. Các query builder ở đây đều tạo cùng loại Product là chuỗi, nên có thể thao tác qua interface chung. Nếu thêm Builder mới, interface SQLQueryBuilder cho phép truyền nó vào client code hiện có mà không làm hỏng chương trình.
 */
function clientCode(SQLQueryBuilder $queryBuilder)
{
    // ...

    $query = $queryBuilder
        ->select("users", ["name", "email", "password"])
        ->where("age", 18, ">")
        ->where("age", 30, "<")
        ->limit(10, 20)
        ->getSQL();

    echo $query;

    // ...
}


/**
 * Ứng dụng chọn loại query builder phù hợp dựa trên cấu hình hiện tại hoặc môi trường chạy.
 */
// if ($_ENV['database_type'] == 'postgres') {
//     $builder = new PostgresQueryBuilder(); } else {
//     $builder = new MysqlQueryBuilder(); }
//
// clientCode($builder);


echo "Thử Query Builder cho MySQL:\n";
clientCode(new MysqlQueryBuilder());

echo "\n\n";

echo "Thử Query Builder cho PostgreSQL:\n";
clientCode(new PostgresQueryBuilder());
