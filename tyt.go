package main

import "fmt"

func main() {

	var coffePrice = 4.50

	pointerToCoffePrice := &coffePrice
	*pointerToCoffePrice = 5

	fmt.Print(coffePrice)
}