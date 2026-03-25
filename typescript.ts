class Student {
    name: string;
    marks: number;

    constructor(name: string, marks: number) {
        this.name = name;
        this.marks = marks;
    }

    // Method using control statement (if-else)
    checkResult(): void {
        if (this.marks >= 75) {
            console.log(this.name + " got Distinction");
        } else if (this.marks >= 50) {
            console.log(this.name + " got Pass");
        } else {
            console.log(this.name + " got Fail");
        }
    }
}

// Creating object
let s1 = new Student("Shreya", 82);
let s2 = new Student("Ravi", 48);

// Calling method
s1.checkResult();
s2.checkResult();