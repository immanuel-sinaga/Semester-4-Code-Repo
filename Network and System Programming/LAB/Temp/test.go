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

func checkFriends() {

	ctx, cancel := context.WithTimeout(context.Background(),5* time.Second)
    defer cancel()

	req, err := http.NewRequestWithContext(ctx, hhtp.MethodGet, "http://127.0.0.1:8080/vk/friends", nil)
	handler.HandleError(err)

	resp, err := http.DefaultClient.Do(req)
	handler.HandleError(err)
	defer resp.Body.Close()

	body, err := io.ReadAll(resp.Body)
	handler.HandleError(err)

	fmt.Print(resp.Body)
	fmt.Println(string(body))
}

func sendMessage(){

	var name string
	var message string

	reader := bufio.NewReader(os.Stdin)

	for{
		fmt.Print("asdf")

		name, _ = reader.ReadString('\n')

		name = strings.TrimSpace(name)

		re := regexp.MustCompile(`^[a-zA-Z]+$`)

		if re.MatchString(name){
			break}
	}

	for{
		fmt.Print("asdf")

		message, _ = reader.ReadString('\n')

		message = strings.TrimSpace(message)


		if len(message) >= 9{
			break
		}
	}

	reqBody := bytes.NewBuffer(nil)
	w := multipart.NewWriter(reqBody)
	file, err := os.Create(name + ".txt")
	handler.HandleError(err)
	defer file.Close()

	_, err = file.WriteString(message)
	handler.HandleError(err)

	formField, err := w.CreateFormFile("file", name +".txt")
	handler.HandleError(err)

	_, err = io.Copy(formField, file)
	handler.HandleError(err)

	w.Close()


	ctx, cancel := context.WithTimeout(context.Background(),5* time.Second)
    defer cancel()

	req, err := http.NewRequestWithContext(ctx, http.MethodGet, "http://127.0.0.1:8080/vk/friends", nil)
	handler.HandleError(err)

	req.Header.Set("Content-Type", w.FormDataContentType())

	resp, err := http.DefaultClient.Do(req)
	handler.HandleError(err)
	defer resp.Body.Close()

	body, err := io.ReadAll(resp.Body)
	handler.HandleError(err)

	fmt.Print(resp.Body)
	fmt.Println(string(body))
}
	

func main