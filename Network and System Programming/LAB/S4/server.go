package main

import (
	"fmt"
	"net"
)

func main() {
	conn, err :=net.ListenPacket("udp", "127.0.0.1:8080")
	if err != nil{
		panic(err)
	}
	defer conn.Close()
	for{
		buffer := make([]byte, 1024)
		n, addr, err := conn.ReadFrom(buffer)
		if err != nil{
			panic(err)
		}
		fmt.Println("Recieved request form client")
		fmt.Println("Messege: ",string(buffer[:n]), "From: ", addr.String())
		_, err = conn.WriteTo([]byte("Hello from server!"), addr)
		if err != nil{
			panic(err)
		}
	}
}