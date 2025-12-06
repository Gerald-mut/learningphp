$soaps = [
    "name" => "dettol",
    "price" => "3.00",
    "inStock" => "true"
    ];

$taxRate = 0.99;

foreach($soaps as $soap) {
    if ($soap['inStock'] == true) {
        $total = $soap['price'] + $taxRate;
        echo $soap['name'] . "costs: " . $total;
    }
    else {
        echo "out of stock";
    }
}