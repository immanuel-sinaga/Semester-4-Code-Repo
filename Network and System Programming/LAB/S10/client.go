package main

import (
	"bufio"
	"bytes"
	"encoding/json"
	"fmt"
	"io"
	"main/model"
	"net/http"
	"os"
)

func main() {
	resp, err := http.Get("http://localhost:1234/home")
	if err != nil {
		panic(err)
	}
	defer resp.Body.Close()

	data, err := io.ReadAll(resp.Body)
	if err != nil {
		panic(err)
	}
	fmt.Println(string(data))

	scanner := bufio.NewScanner(os.Stdin)
	var newName string
	var newPassword string
	fmt.Print("Input name: ")
	scanner.Scan()
	newName = scanner.Text()

	fmt.Print("Input password: ")
	scanner.Scan()
	newPassword = scanner.Text()
	

	newUser := model.User{
		Name: newName,
		Password: newPassword,
	}

	jsonData, err := json.Marshal(newUser)
	if err != nil {
		panic(err)
	}
	reqBody := bytes.NewBuffer(jsonData)

	resp, err = http.Post("http://localhost:1234/update", "application/json", reqBody)
	resp, err = http.Get("http://localhost:1234/profile")
	data, err = io.ReadAll(resp.Body)
	if err != nil {
		panic(err)
	}
	var user model.User
	err = json.Unmarshal(data, &user)
	if err != nil {
		panic(err)
	}
	fmt.Printf("Name: %s", user.Name)
	fmt.Printf("Password: %s", user.Password)
}