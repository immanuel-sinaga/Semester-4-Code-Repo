package main

import (
	"bufio"
	"encoding/binary"
	"fmt"
	"net"
	"os"
)

func menu(){
	fmt.Println("1. Send Messege")
	fmt.Println("2. Exit")

	var choice int
	fmt.Scan((&choice))

	if (choice == 1){
		sendMessege()
	}else {
		return
	}
}

func sendMessege() {
	reader := bufio.NewReader((os.Stdin))
	conn, err := net.Dial("tcp", "127.0.0.1:85")
	if err != nil {
		fmt.Println(err)
		return
	}

	defer conn.Close()

	var messege string
	fmt.Print("Enter a messege: ")
	messege, _ = reader.ReadString('\n')

	err = binary.Write(conn, binary.BigEndian, uint32(len(messege)))

	if err != nil {
		fmt.Println(err)
		return
	}
	conn.Write([]byte(messege))

	var size uint32
	binary.Read(conn, binary.BigEndian, &size)
	if err != nil {
		fmt.Println(err)
		return
	}
	buffer := make([]byte, size)
	conn.Read(buffer)
	fmt.Println((string(buffer)))
}

func main(){
	menu()
}
