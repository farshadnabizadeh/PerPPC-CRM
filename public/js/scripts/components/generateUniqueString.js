export function generateUniqueString() {
    const timestamp = new Date().getTime();
    const randomNumber = Math.floor(Math.random() * 1000);
    const uniqueString = `unique_${timestamp}_${randomNumber}`;
    return uniqueString;
}
