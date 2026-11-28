<?php

namespace tqt97\Visitor\Practical;

/**
 * Design Pattern Visitor.
 * Mục đích: Tách các thuật toán khỏi cấu trúc đối tượng mà chúng thao tác.
 * Ví dụ thực tế minh họa cách áp dụng mẫu trong một tình huống gần với ứng dụng.
 */

/**
 * Interface Component khai báo phương thức accept Visitor. Concrete Component phải gọi phương thức Visitor có kiểu tham số tương ứng với chính component đó.
 */
interface Entity
{
    public function accept(Visitor $visitor): string;
}

/**
 * Concrete Component Company.
 */
class Company implements Entity
{
    private $name;

    /**
     * @var Department[]
     */
    private $departments;

    public function __construct(string $name, array $departments)
    {
        $this->name = $name;
        $this->departments = $departments;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDepartments(): array
    {
        return $this->departments;
    }

    // ...

    public function accept(Visitor $visitor): string
    {
        // Company component cần gọi phương thức visitCompany.
        // Nguyên tắc này áp dụng cho mọi component.
        return $visitor->visitCompany($this);
    }
}

/**
 * Concrete Component Department.
 */
class Department implements Entity
{
    private $name;

    /**
     * @var Employee[]
     */
    private $employees;

    public function __construct(string $name, array $employees)
    {
        $this->name = $name;
        $this->employees = $employees;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmployees(): array
    {
        return $this->employees;
    }

    public function getCost(): int
    {
        $cost = 0;
        foreach ($this->employees as $employee) {
            $cost += $employee->getSalary();
        }

        return $cost;
    }

    // ...

    public function accept(Visitor $visitor): string
    {
        return $visitor->visitDepartment($this);
    }
}

/**
 * Concrete Component Employee.
 */
class Employee implements Entity
{
    private $name;

    private $position;

    private $salary;

    public function __construct(string $name, string $position, int $salary)
    {
        $this->name = $name;
        $this->position = $position;
        $this->salary = $salary;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPosition(): string
    {
        return $this->position;
    }

    public function getSalary(): int
    {
        return $this->salary;
    }

    // ...

    public function accept(Visitor $visitor): string
    {
        return $visitor->visitEmployee($this);
    }
}

/**
 * Interface Visitor khai báo một phương thức visit cho mỗi lớp Concrete Component.
 */
interface Visitor
{
    public function visitCompany(Company $company): string;

    public function visitDepartment(Department $department): string;

    public function visitEmployee(Employee $employee): string;
}

/**
 * Concrete Visitor phải triển khai phương thức cho từng Concrete Component.
 */
class SalaryReport implements Visitor
{
    public function visitCompany(Company $company): string
    {
        $output = "";
        $total = 0;

        foreach ($company->getDepartments() as $department) {
            $total += $department->getCost();
            $output .= "\n--" . $this->visitDepartment($department);
        }

        $output = $company->getName() .
            " (USD" . number_format($total, 2, '.', ',') . ")\n" . $output;

        return $output;
    }

    public function visitDepartment(Department $department): string
    {
        $output = "";

        foreach ($department->getEmployees() as $employee) {
            $output .= "   " . $this->visitEmployee($employee);
        }

        $output = $department->getName() .
            " (USD" . number_format($department->getCost(), 2, '.', ',') . ")\n\n" .
            $output;

        return $output;
    }

    public function visitEmployee(Employee $employee): string
    {
        return '$' . number_format($employee->getSalary(), 2, '.', ',') .
            " " . $employee->getName() .
            " (" . $employee->getPosition() . ")\n";
    }
}

/**
 * Client code.
 */

$mobileDev = new Department("Mobile Development", [
    new Employee("Albert Falmore", "nhà thiết kế", 100000),
    new Employee("Ali Halabay", "lập trình viên", 100000),
    new Employee("Sarah Konor", "lập trình viên", 90000),
    new Employee("Monica Ronaldino", "kỹ sư QA", 31000),
    new Employee("James Smith", "kỹ sư QA", 30000),
]);
$techSupport = new Department("Tech Support", [
    new Employee("Larry Ulbrecht", "giám sát", 70000),
    new Employee("Elton Pale", "nhân viên vận hành", 30000),
    new Employee("Rajeet Kumar", "nhân viên vận hành", 30000),
    new Employee("John Burnovsky", "nhân viên vận hành", 34000),
    new Employee("Sergey Korolev", "nhân viên vận hành", 35000),
]);
$company = new Company("SuperStarDevelopment", [$mobileDev, $techSupport]);

$report = new SalaryReport();

echo "Client: Tôi có thể in báo cáo cho toàn công ty:\n\n";
echo $company->accept($report);

echo "\nClient: ...hoặc cho các đối tượng khác nhau " .
    "chẳng hạn như nhân viên, phòng ban hoặc toàn công ty:\n\n";
$someEmployee = new Employee("Một nhân viên", "nhân viên vận hành", 35000);
$differentEntities = [$someEmployee, $techSupport, $company];
foreach ($differentEntities as $entity) {
    echo $entity->accept($report) . "\r\n";
}

// $export = new JSONExport(); 
// echo $company->accept($export);
