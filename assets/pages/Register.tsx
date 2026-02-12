import React, {Component, useEffect, useState} from 'react';
import { RouteComponentProps } from 'react-router';
import Job from '../models/Job';
import User from '../models/user';
// import Form from "react-validation/build/form";
// import Input from "react-validation/build/input";
import authService from '../services/auth.service';
import JobService from "../services/job.service"

// function Register({history}) {
const Register: React.FunctionComponent<RouteComponentProps> = ({history}) => {
    // const [firstname, setFirstname] = useState("")
    // const [lastname, setLastname] = useState("")
    // const [email, setEmail] = useState("");
    // const [password, setPassword] = useState("")
    // const [passwordConfirmation, setPasswordConfirmation] = useState("")
    const [user, setUser] = useState(new User())

    const [errors, setErrors] = useState(new User())
    const [loading, setLoading] = useState(false)
    // const [message, setMessage] = useState("")

    const [jobs, setJobs] = useState([] as Job[])

    useEffect(() => {
        async () => {
            try {
                const response = await JobService.getJobs()
                console.log(response["hydra:member"])
                const jobs = response["hydra:member"]
                setJobs(response["hydra:member"])
                setUser({...user, job: jobs[0]['@id']})
            } catch (error) {
                console.warn(error)
            }
        }
        
    }, [])

    let handleRegister = async (e: React.FormEvent<HTMLFormElement>) => {
        e.preventDefault()
        console.log(e)
        console.log(user)

        try {
            if (user.password && user.password == user.passwordConfirmation) {
                const response = await authService.register(user)
                // console.log(errors)
                // ***** toast success *****
                setErrors(new User())
                history.replace('/login')
            } else {
                // console.log(errors)
                // console.log(errors.passwordConfirmation)
                // let passwordErrors = errors
                let passwordErrors = new User()
                // passwordErrors.passwordConfirmation = "Le mot de passe ne correspond pas"
                passwordErrors['passwordConfirmation'] = "Le mot de passe ne correspond pas"
                // passwordErrors.firstName = "Chelou"
                // console.log(passwordErrors)
                // setErrors(passwordErrors)
                // let tab = []
                // tab['firstName'] = "chelou"
                setErrors(passwordErrors)
                // console.log(errors.passwordConfirmation)
            }
        } catch (error) {
            // console.warn(error)
            const apiErrors = new User()
            // if(error['violations']) {
            //     error.violations.map((violation) => {
            //         apiErrors[violation.propertyPath] = violation.message
            //         // setErrors({...errors, [violation.propertyPath]: violation.message})
            //     })
            // }
            console.warn(apiErrors)
            setErrors(apiErrors)
            // console.warn(errors.firstName)
        }
        
    }

    let changeHandler = ({currentTarget}: React.ChangeEvent<HTMLInputElement> | React.ChangeEvent<HTMLSelectElement>) => {
        // let name = currentTarget.name
        // let value = currentTarget.value
        let {name, value} = currentTarget
        // this.setState({ [event.target.name]: event.target.value });
        setUser({...user, [name]: value})
    }

    // let changeHandlerSelect = ({currentTarget}: React.ChangeEvent<HTMLSelectElement>) => {
    //     // let name = currentTarget.name
    //     // let value = currentTarget.value
    //     let {name, value} = currentTarget
    //     // this.setState({ [event.target.name]: event.target.value });
    //     setUser({...user, [name]: value})
    // }

    return (
        <div className="container">
            <div className="row centered-form">
                <div className="col-xs-12 col-sm-8 col-md-4 col-sm-offset-2 col-md-offset-4">
                    <div className="panel panel-default">
                        <div className="panel-heading">
                            <h3 className="panel-title">Please sign up for Make we clap<small>It's free!</small></h3>
                        </div>
                        <div className="panel-body">
                            <form 
                            onSubmit={handleRegister}
                            role="form">
                                <div className="row">
                                    <div className="col-xs-6 col-sm-6 col-md-6">
                                        <div className="form-group">
                                            <input type="text" name="firstName" id="first_name" 
                                            className={"form-control input-sm" + (errors.firstName && " is-invalid")} 
                                            placeholder="First Name"
                                            value={user.firstName}
                                            onChange={e => changeHandler(e)} />
                                            <div className="invalid-feedback">{errors.firstName}</div>
                                        </div>
                                    </div>
                                    <div className="col-xs-6 col-sm-6 col-md-6">
                                        <div className="form-group">
                                            <input type="text" name="lastName" id="last_name" 
                                            className={"form-control input-sm" + (errors.lastName && " is-invalid")}
                                            placeholder="Last Name"
                                            value={user.lastName}
                                            onChange={e => changeHandler(e)} />
                                            <div className="invalid-feedback">{errors.lastName}</div>
                                        </div>
                                    </div>
                                </div>

                                <div className="form-group">
                                    <input type="email" name="email" id="email" 
                                    className={"form-control input-sm" + (errors.email && " is-invalid")}
                                    placeholder="Email Address"
                                    value={user.email}
                                    onChange={e => changeHandler(e)} />
                                    <div className="invalid-feedback">{errors.email}</div>
                                </div>

                                <div className="row">
                                    <div className="col-xs-6 col-sm-6 col-md-6">
                                        <div className="form-group">
                                            <input type="password" name="password" id="password" 
                                            className={"form-control input-sm" + (errors.password && " is-invalid")}
                                            placeholder="Password"
                                            value={user.password}
                                            onChange={e => changeHandler(e)} />
                                            <div className="invalid-feedback">{errors.password}</div>
                                        </div>
                                    </div>
                                    <div className="col-xs-6 col-sm-6 col-md-6">
                                        <div className="form-group">
                                            <input type="password" name="passwordConfirmation" id="password_confirmation" 
                                            className={"form-control input-sm" + (errors.passwordConfirmation && " is-invalid")} 
                                            placeholder="Confirm Password"
                                            value={user.passwordConfirmation}
                                            onChange={e => changeHandler(e)} />
                                            <div className="invalid-feedback">{errors.passwordConfirmation}</div>
                                        </div>
                                    </div>
                                </div>

                                <div className="row">
                                    <div className="form-group">
                                        <select name="job"
                                        value={user.job?.id}
                                        onChange={e => changeHandler(e)}>
                                            {jobs.map(job => (
                                                <option key={job.id} value={'/api/jobs/' + job.id}>{job.label}</option>
                                            ))}                                           
                                        </select>
                                    </div>
                                </div>
                                
                                <input type="submit" value="Register" className="btn btn-info btn-block"></input>
                            
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    )
}

export default Register