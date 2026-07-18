import http from "k6/http";
import { sleep, check } from "k6";
import { htmlReport } from "https://raw.githubusercontent.com/benc-uk/k6-reporter/main/dist/bundle.js";
import { textSummary } from "https://jslib.k6.io/k6-summary/0.0.1/index.js";

export const options = {
    stages: [
        { duration: "10s", target: 200 },
        { duration: "30s", target: 1000 },
        { duration: "10s", target: 0 },
    ],
};

export default function () {
    let res = http.get("http://127.0.0.1:8000");
    check(res, { "status is 200": (r) => r.status === 200 });
    sleep(1);
}

export function handleSummary(data) {
    return {
        "summary.html": htmlReport(data),
        stdout: textSummary(data, { indent: " ", enableColors: true }),
    };
}
