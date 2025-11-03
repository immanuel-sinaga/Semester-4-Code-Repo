package main

import (
	"bufio"
	"bytes"
	"context"
	"fmt"
	"io"
	"main/handler"
	"mime/multipart"
	"net/http"
	"os"
	"regexp"
	"strings"
	"time"
)

func getFriends() {
	ctx, cancel := context.WithTimeout(context.Background(), 5*time.Second)
    defer cancel()

	req, err := http.NewRequestWithContext(ctx, http.MethodGet, "http://127.0.0.1:8080/vk/friends", nil)
	handler.HandlerError(err)

	resp, err := http.DefaultClient.Do(req)
	defer resp.Body.Close()
	handler.HandlerError(err)

	body, err := io.ReadAll(resp.Body)
	handler.HandlerError(err)

	fmt.Print(resp.Status)	
	fmt.Println(string(body))
}

func sendMessage(){
	var name string
	var message string

	reader := bufio.NewReader(os.Stdin)

	for{
		fmt.Print("Enter your name: ")

		name, _ = reader.ReadString('\n')
		name = strings.TrimSpace(name)

		re := regexp.MustCompile(`^[a-zA-Z]+$`)

		if re.MatchString(name){
			break
		}
	}

	for{
		fmt.Print("Enter your message: ")

		message, _ = reader.ReadString('\n')
		message = strings.TrimSpace(message)

		if len(message) >= 9{
			break
		}
	}

	reqBody := bytes.NewBuffer(nil)
	w := multipart.NewWriter(reqBody)
	file, err := os.Create(name +".txt")
	handler.HandlerError(err)
	defer file.Close()

	_, err = file.WriteString(message)
	handler.HandlerError(err)

	formField, err := w.CreateFormFile("file", name +".txt")
	handler.HandlerError(err)

	_, err = io.Copy(formField, file)
	handler.HandlerError(err)

	w.Close()


	ctx, cancel := context.WithTimeout(context.Background(), 5*time.Second)
    defer cancel()

	req, err := http.NewRequestWithContext(ctx, http.MethodPost, "http://127.0.0.1:8080/vk/send", nil)
	handler.HandlerError(err)

	req.Header.Set("Content-Type", w.FormDataContentType())

	resp, err := http.DefaultClient.Do(req)
	defer resp.Body.Close()
	handler.HandlerError(err)

	body, err := io.ReadAll(resp.Body)
	handler.HandlerError(err)

	fmt.Print(resp.Status)	
	fmt.Println(string(body))

}

func main(){
	var choice int

	for{
		fmt.Println("0. exit")
		fmt.Println("1. check")
		fmt.Println("2. send")
		fmt.Print(">>")
		fmt.Scanln(&choice)

		if choice == 0{
			break
		} else if choice == 1{
			getFriends()
		} else if choice == 2 {
			sendMessage()
		}
		}
}



