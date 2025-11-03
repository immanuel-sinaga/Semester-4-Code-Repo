package main

import (
	"bufio"
	"bytes"
	"encoding/json"
	"fmt"
	"io"
	"main/request"
	"net/http"
	"os"
	"strings"
)

func main() {
	
	var username string
	var password string

	reader := bufio.NewReader(os.Stdin)
	fmt.Print("Enter your username: ")
	username, _ = reader.ReadString('\n')
	username = strings.TrimSpace(username)

	fmt.Print("Enter your password: ")
	password, _ = reader.ReadString('\n')
	password = strings.TrimSpace(password)

	loginRequest := request.LoginRequest{
		Username: username,
		Password: password,
	}

	jsonData, err := json.Marshal(loginRequest)
	if err != nil {
		panic(err)
	}

	reqBody := bytes.NewBuffer(jsonData)
	resp, err := http.Post("http://localhost:8080/login","application/json", reqBody)
	if err != nil {
		panic(err)
	}

	fmt.Print(resp.Header)
	fmt.Print(resp.Body)
	fmt.Print(resp.StatusCode)

	data, err := io.ReadAll(resp.Body)
	if err != nil {
		panic(err)
	}
	fmt.Println(string(data))
}