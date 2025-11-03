package main

import (
	"bufio"
	"bytes"
	"context"
	"fmt"
	"io"
	"mime/multipart"
	"net/http"
	"os"
	"regexp"
	"strings"
	"time"
)

func getFriends(){
	ctx, cancel := context.WithTimeout(context.Background(), 5*time.Second)
	defer cancel()

	req, err := http.NewRequestWithContext(ctx, http.MethodGet, "http://127.0.0.1:8080/vk/friends", nil)
	if err != nil{
		panic((err))
	}

	resp, err := http.DefaultClient.Do(req)
	if err != nil{
		panic((err))
	}

	body, err := io.ReadAll(resp.Body)
	if err != nil{
		panic((err))
	}

	fmt.Println("Method:", resp.StatusCode)
	fmt.Println("Response server: ", string(body))
	defer resp.Body.Close()
}

func sendMessage(){
	var name string
	var message string

	reader := bufio.NewReader(os.Stdin)

	for{
		fmt.Print("Enter your file name: ")
		name, _ := reader.ReadString('\n')
		name = strings.TrimSpace(name)
		re := regexp.MustCompile(`^[a-zA-Z]+$`)

		if re.MatchString(name){
			break
		}
	}

	for{
		fmt.Print("Enter your message: ")
		message, _ := reader.ReadString('\n')
		message = strings.TrimSpace(message)
		if(len(message) >= 9){
			break
		}
	}
	reqBody := bytes.NewBuffer(nil)

	w := multipart.NewWriter(reqBody)

	file, _ := os.Create(name + ".txt")
	
	_, err := file.WriteString(message)
	if err != nil{
		panic((err))
	}

	formField, _ := w.CreateFormFile("file", name + ".txt")

	_, err = io.Copy(formField, file)
	if err != nil{
		panic((err))
	}

	w.Close()

	ctx, cancel := context.WithTimeout(context.Background(), 5*time.Second)
	defer cancel()

	req, err := http.NewRequestWithContext(ctx, http.MethodPost, "http://127.0.0.1:8080/vk/send", reqBody)

	req.Header.Set("Content-Type", w.FormDataContentType())

	resp, err := http.DefaultClient.Do(req)
	if err != nil{
		panic((err))
	}

	body, err := io.ReadAll(resp.Body)
	if err != nil{
		panic((err))
	}

	fmt.Println("Method:", resp.StatusCode)
	fmt.Println("Response server: ", string(body))
	defer resp.Body.Close()
}

func main() {
	for {
		var choice int
		fmt.Println("Menu:")
		fmt.Println("1. Check Friends")
		fmt.Println("2. Send a Message")
		fmt.Println("3. Exit")
		fmt.Scanln(&choice)

		if (choice == 1) {
			getFriends()
		}else if (choice == 2) {
			sendMessage()
		}else if (choice == 3) {
			break
		}
	}

}