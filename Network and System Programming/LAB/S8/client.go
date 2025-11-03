package main

import (
	"fmt"
	"io"
	"net/http"
	"strings"
)

func main() {
	resp, err := http.Post("https://localhost:1234/post", "text/plain", strings.NewReader("Hello server..."))
	if err != nil {
		fmt.Println(err)
		return
	}
	resp, err = http.Get("https://localhost:1234/welcome")
	if err != nil {
		fmt.Println(err)
		return
	}
	defer resp.Body.Close()
	data, err := io.ReadAll(resp.Body)
	if err != nil {
		fmt.Println(err)
		return
	}
	fmt.Println("Server: ", string(data))
}